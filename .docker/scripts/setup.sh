#!/bin/bash

# ============================================================================
# LIS ENVIRONMENT CONTROL SCRIPT
# ============================================================================

set -e

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "$SCRIPT_DIR/../../" && pwd)"
DOCKER_COMPOSE="docker compose"

cd "$PROJECT_ROOT" || exit 1

# ----------------------------------------------------------------------------
# Colors
# ----------------------------------------------------------------------------
CYAN='\033[36m'
GREEN='\033[32m'
YELLOW='\033[33m'
RED='\033[31m'
RESET='\033[0m'

# ----------------------------------------------------------------------------
# Global Flags
# ----------------------------------------------------------------------------
FORCE=false
DRY_RUN=false
OVERWRITE_ALL=false

# ----------------------------------------------------------------------------
# Logging Helpers
# ----------------------------------------------------------------------------
log_info()    { echo -e "${CYAN}$1${RESET}"; }
log_success() { echo -e "${GREEN}$1${RESET}"; }
log_warn()    { echo -e "${YELLOW}$1${RESET}"; }
log_error()   { echo -e "${RED}$1${RESET}"; }

run_cmd() {
    if [ "$DRY_RUN" = true ]; then
        log_info "[DRY-RUN] $1"
    else
        eval "$1"
    fi
}

# ----------------------------------------------------------------------------
# File Operations
# ----------------------------------------------------------------------------
copy_file() {
    SOURCE=$1
    TARGET=$2

    if [ ! -f "$SOURCE" ]; then
        log_error "Source file not found: $SOURCE"
        return
    fi

    if [ -f "$TARGET" ] && [ "$FORCE" = false ] && [ "$OVERWRITE_ALL" = false ]; then
        log_warn "Skipped existing file: $TARGET"
        return
    fi

    run_cmd "cp \"$SOURCE\" \"$TARGET\""
    log_success "Copied: $TARGET"
}

remove_file() {
    TARGET=$1
    if [ -f "$TARGET" ]; then
        run_cmd "rm -f \"$TARGET\""
        log_warn "Removed: $TARGET"
    fi
}

confirm_action() {
    read -p "Are you absolutely sure? (y/N): " CONFIRM
    [[ "$CONFIRM" == "y" || "$CONFIRM" == "Y" ]]
}

# ----------------------------------------------------------------------------
# Check Existing Files (Ask Once)
# ----------------------------------------------------------------------------
check_existing_files() {

    FILES=("$@")
    EXISTING=()

    for FILE in "${FILES[@]}"; do
        if [ -f "$FILE" ]; then
            EXISTING+=("$FILE")
        fi
    done

    if [ ${#EXISTING[@]} -gt 0 ] && [ "$FORCE" = false ]; then

        log_warn "The following files already exist:"
        for f in "${EXISTING[@]}"; do
            echo "  - $f"
        done

        read -p "Overwrite ALL existing files? (y/N): " CONFIRM

        if [[ "$CONFIRM" == "y" || "$CONFIRM" == "Y" ]]; then
            OVERWRITE_ALL=true
        else
            log_warn "Existing files will be skipped."
        fi
    fi
}

# ----------------------------------------------------------------------------
# Operations
# ----------------------------------------------------------------------------
setup() {

    log_info "====== [ Setup Project ] ======"

    TARGET_FILES=(
        ".env"
        "Dockerfile"
        "docker-compose.yml"
        ".docker/nginx/conf/nginx.conf"
        ".docker/nginx/conf.d/default.conf"
        ".docker/php/local.ini"
    )

    check_existing_files "${TARGET_FILES[@]}"

    copy_file ".env.example" ".env"
    copy_file ".docker/blueprints/Dockerfile.example" "Dockerfile"
    copy_file ".docker/blueprints/docker-compose.yml.example" "docker-compose.yml"
    copy_file ".docker/nginx/conf/nginx.conf.example" ".docker/nginx/conf/nginx.conf"
    copy_file ".docker/nginx/conf.d/default.conf.example" ".docker/nginx/conf.d/default.conf"
    copy_file ".docker/php/local.ini.example" ".docker/php/local.ini"

    log_info "Building and launching containers..."

    run_cmd "$DOCKER_COMPOSE up -d --build"

    if [ "$DRY_RUN" = false ]; then
        # Wait for the database to accept connections before migrating
        log_info "Waiting for database to be ready..."
        ATTEMPTS=0
        MAX_ATTEMPTS=30
        until $DOCKER_COMPOSE exec -T app php artisan db:monitor >/dev/null 2>&1 \
            || $DOCKER_COMPOSE exec -T app php artisan migrate:status >/dev/null 2>&1; do
            ATTEMPTS=$((ATTEMPTS + 1))
            if [ "$ATTEMPTS" -ge "$MAX_ATTEMPTS" ]; then
                log_warn "Database not ready after ${MAX_ATTEMPTS}s - skipping migration & seeding."
                log_success "Environment ready (migrations/seeding skipped)."
                return
            fi
            sleep 1
        done
        log_success "Database is ready."
    fi

    log_info "Running database migrations & seeding..."
    run_cmd "$DOCKER_COMPOSE exec -T app php artisan migrate --seed"

    log_success "Environment ready (migrated & seeded)."
}

clean() {

    log_error "====== [ DANGER: Destructive Clean ] ======"

    log_warn "This will remove:"
    echo "  - Containers"
    echo "  - Volumes"
    echo "  - Images"
    echo "  - Networks"
    echo "  - Generated config files"

    if confirm_action; then

        run_cmd "$DOCKER_COMPOSE down -v --rmi all --remove-orphans"

        remove_file ".env"
        remove_file "Dockerfile"
        remove_file "docker-compose.yml"
        remove_file ".docker/nginx/conf/nginx.conf"
        remove_file ".docker/nginx/conf.d/default.conf"
        remove_file ".docker/php/local.ini"

        log_success "Clean complete."

    else
        log_warn "Aborted."
    fi
}

usage() {
    echo -e "${CYAN}Usage:${RESET}"
    echo "  $0 setup [--force] [--dry-run]"
    echo "  $0 clean [--dry-run]"
    exit 1
}

# ----------------------------------------------------------------------------
# Argument Parsing
# ----------------------------------------------------------------------------
COMMAND=$1
shift || true

while [[ "$#" -gt 0 ]]; do
    case "$1" in
        --force) FORCE=true ;;
        --dry-run) DRY_RUN=true ;;
        *) usage ;;
    esac
    shift
done

# ----------------------------------------------------------------------------
# Dispatcher
# ----------------------------------------------------------------------------
case "$COMMAND" in
    setup) setup ;;
    clean) clean ;;
    *) usage ;;
esac
