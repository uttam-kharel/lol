#!/bin/bash

# ============================================================================
# LIS DOCKER CONTROL SCRIPT
# ============================================================================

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
# Logging Helpers
# ----------------------------------------------------------------------------
log_info()    { echo -e "${CYAN}$1${RESET}"; }
log_success() { echo -e "${GREEN}$1${RESET}"; }
log_warn()    { echo -e "${YELLOW}$1${RESET}"; }
log_error()   { echo -e "${RED}$1${RESET}"; }

# ----------------------------------------------------------------------------
# Resolve a container name (e.g. lis-app) back to its compose service (app)
# ----------------------------------------------------------------------------
resolve_service() {
    local ARG="$1"
    local FOUND

    # Already a service name -> use as-is
    if $DOCKER_COMPOSE config --services 2>/dev/null | grep -qx "$ARG"; then
        echo "$ARG"
        return 0
    fi

    # Otherwise look up the service owning that container name (running or stopped)
    FOUND=$($DOCKER_COMPOSE ps -a --format '{{.Service}} {{.Names}}' 2>/dev/null | awk -v name="$ARG" '$2 == name { print $1; exit }')
    if [ -n "$FOUND" ]; then
        log_warn "Container '$ARG' maps to service '$FOUND'."
        echo "$FOUND"
        return 0
    fi

    # Unknown target - let docker report the real error
    log_error "Unknown service or container: $ARG"
    echo "$ARG"
}

case "$1" in
     up)
        log_info "====== [ Starting Containers ] ======"
        $DOCKER_COMPOSE up -d
        log_success "Containers are running."
        ;;
     down)
        log_info "====== [ Stopping Containers ] ======"
        $DOCKER_COMPOSE down
        log_success "Containers stopped."
        ;;
    build)
        log_info "====== [ Rebuilding Images ] ======"
        $DOCKER_COMPOSE build --no-cache
        $DOCKER_COMPOSE up -d
        ;;
    shell)
        SERVICE=$(resolve_service "${2:-app}")
        log_info "====== [ $SERVICE Shell ] ======"
        log_warn "Type 'exit' to return to your host terminal."
        $DOCKER_COMPOSE exec "$SERVICE" sh
        ;;
    stats)
        docker stats --format "table {{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}\t{{.NetIO}}\t{{.BlockIO}}"
        ;;
    doctor)
        log_info "====== [ Project Diagnostic ] ======"
        echo -n "Checking Docker Engine... "
        if docker info >/dev/null 2>&1; then log_success "OK"; else log_error "FAILED"; fi

        echo -n "Checking Environment (.env)... "
        if [ -f ".env" ]; then log_success "OK"; else log_error "MISSING"; fi

        echo -n "Checking Container Status... "
        RUNNING=$($DOCKER_COMPOSE ps --filter "status=running" -q | wc -l)
        if [ "$RUNNING" -ge 4 ]; then
            echo -e "${GREEN}All Active${RESET}"
            echo -n "Checking Database Connectivity... "
            if $DOCKER_COMPOSE exec app php artisan db:monitor >/dev/null 2>&1 || $DOCKER_COMPOSE exec app php artisan migrate:status >/dev/null 2>&1; then
                log_success "Connected"
            else
                log_warn "Waiting for DB boot..."
            fi
        else
            log_error "$RUNNING/4 containers running - run 'make up'"
        fi
        ;;
    fix-permissions)
        log_info "====== [ Fixing Permissions ] ======"
        $DOCKER_COMPOSE exec app sh -c "chown -R lis:lis storage bootstrap/cache && chmod -R 775 storage bootstrap/cache"
        log_success "Permissions fixed."
        ;;
    logs)
        $DOCKER_COMPOSE logs -f
        ;;
    tail)
        SERVICE=$(resolve_service "${2:-app}")
        log_info "====== [ Tail $SERVICE ] ======"
        $DOCKER_COMPOSE logs -f "$SERVICE"
        ;;
    artisan)
        [ -z "$2" ] && log_warn "Usage: make artisan [command]" && exit 0
        shift
        $DOCKER_COMPOSE exec app php artisan "$@"
        ;;
    composer)
        [ -z "$2" ] && log_warn "Usage: make composer [command]" && exit 0
        shift
        $DOCKER_COMPOSE exec app composer "$@"
        ;;
    npm)
        [ -z "$2" ] && log_warn "Usage: make npm [command]" && exit 0
        shift
        $DOCKER_COMPOSE exec node npm "$@"
        ;;
    *)

        log_error "Usage: $0 {up|down|build|shell|stats|doctor|fix-permissions|logs|tail|artisan|composer|npm}"
        exit 1
        ;;
esac
