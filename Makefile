# ============================================================================
# LIS PROJECT CONTROL CENTER
# ============================================================================
# Minimal Makefile delegating complex logic to .docker/scripts
# ============================================================================

DOCKER_COMPOSE := docker compose
SETUP_SCRIPT   := bash .docker/scripts/setup.sh
DOCKER_SCRIPT  := bash .docker/scripts/docker.sh
LABREPORT_COMPOSE := docker compose -f ../labreport/docker-compose.yml

# Terminal Colors
CYAN   := \033[36m
GREEN  := \033[32m
YELLOW := \033[33m
RED    := \033[31m
RESET  := \033[0m

.PHONY: help setup clean up down build shell logs tail doctor stats artisan composer npm fix-permissions fresh restart ps

help:
	@echo "$(CYAN)========================================================$(RESET)"
	@echo "$(CYAN)              LIS Project Control Center                $(RESET)"
	@echo "$(CYAN)========================================================$(RESET)"
	@echo ""
	@echo "  $(GREEN)make setup$(RESET)        - Setup environment (deps, .env, containers, migrate + seed)"
	@echo "  $(GREEN)make up$(RESET)           - Start development services"
	@echo "  $(GREEN)make down$(RESET)         - Stop services"
	@echo "  $(GREEN)make build$(RESET)        - Force rebuild dev containers"
	@echo ""
	@echo "$(YELLOW)Shells & Observation:$(RESET)"
	@echo "  $(GREEN)make shell [srv]$(RESET)  - Enter a container (app, node, db, or lis-app)"
	@echo "  $(GREEN)make logs$(RESET)         - Follow all container logs"
	@echo "  $(GREEN)make tail [srv]$(RESET)   - Tail specific service (app, node, web, or lis-app)"
	@echo "  $(GREEN)make ps$(RESET)           - Show running status"
	@echo "  $(GREEN)make stats$(RESET)        - Real-time resource usage"
	@echo "  $(GREEN)make doctor$(RESET)       - Run project health check"
	@echo ""
	@echo "$(YELLOW)Tools & Quality:$(RESET)"
	@echo "  $(CYAN)make artisan ...$(RESET)"
	@echo "  $(CYAN)make composer ...$(RESET)"
	@echo "  $(CYAN)make npm ...$(RESET)"
	@echo ""
	@echo "  $(RED)make clean$(RESET)          - Wipe environment & volumes"
	@echo "$(CYAN)========================================================$(RESET)"

# ----------------------------------------------------------------------------
# Lifecycle
# ----------------------------------------------------------------------------
setup:
	@$(SETUP_SCRIPT) setup

up:
	@$(DOCKER_SCRIPT) up
	@$(LABREPORT_COMPOSE) up -d
down:
	@$(DOCKER_SCRIPT) down

restart:
	@$(DOCKER_SCRIPT) down
	@$(DOCKER_SCRIPT) up

build:
	@$(DOCKER_SCRIPT) build

ps:
	@docker compose ps

stats:
	@$(DOCKER_SCRIPT) stats

clean:
	@$(SETUP_SCRIPT) clean

# ----------------------------------------------------------------------------
# Development & Quality
# ----------------------------------------------------------------------------
shell:
	@$(DOCKER_SCRIPT) shell $(filter-out $@,$(MAKECMDGOALS))

logs:
	@$(DOCKER_SCRIPT) logs

tail:
	@$(DOCKER_SCRIPT) tail $(filter-out $@,$(MAKECMDGOALS))

doctor:
	@$(DOCKER_SCRIPT) doctor

artisan:
	@$(DOCKER_SCRIPT) artisan $(filter-out $@,$(MAKECMDGOALS))

composer:
	@$(DOCKER_SCRIPT) composer $(filter-out $@,$(MAKECMDGOALS))

npm:
	@$(DOCKER_SCRIPT) npm $(filter-out $@,$(MAKECMDGOALS))

fix-permissions:
	@$(DOCKER_SCRIPT) fix-permissions

fresh:
	@$(DOCKER_SCRIPT) artisan migrate:fresh --seed

# Prevent make errors
%:
	@:
