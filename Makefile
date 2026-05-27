# ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
# ~   __        __    _ _                          _               _                   ~
# ~   \ \      / /_ _| (_)___ ___  ___  _ __      / \   __ _ _   _(_)_ __ _ __ __ _    ~
# ~    \ \ /\ / / _` | | / __/ __|/ _ \| '_ \    / _ \ / _` | | | | | '__| '__/ _` |   ~
# ~     \ V  V / (_| | | \__ \__ \ (_) | | | |  / ___ \ (_| | |_| | | |  | | | (_| |   ~
# ~      \_/\_/ \__,_|_|_|___/___/\___/|_| |_| /_/   \_\__, |\__,_|_|_|  |_|  \__,_|   ~
# ~                                                    |___/                           ~
# ~                                                                                    ~
# ~ @author: Walisson Aguirra                                                          ~
# ~ @email: walissonaguirra@proton.me                                                  ~
# ~ @date 2026-03-13 12:55 America/Sao_Paulo                                           ~
# ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

.PHONY: help up down build restart logs logs-app logs-nginx ps shell artisan composer migrate fresh seed install clean rebuild status stats test key-generate cache-clear assets

# Suprime mensagens de diretório em chamadas recursivas
MAKEFLAGS += --no-print-directory

# Carrega variáveis do .env se existir
ifneq (,$(wildcard .env))
    include .env
    export
endif

# Variáveis de usuário (resolve problemas de permissão no Linux)
export UID := $(shell id -u)
export GID := $(shell id -g)

# Variáveis
COMPOSE := docker compose -f compose.dev.yml
APP_PORT ?= 8000
NODE_IMAGE ?= node:22-alpine
NODE_RUN := docker run --rm -v $(CURDIR):/app -w /app -u $(UID):$(GID) $(NODE_IMAGE)

# Cores para output
GREEN  := \033[0;32m
YELLOW := \033[0;33m
RED    := \033[0;31m
NC     := \033[0m # No Color

# Permite passar argumentos para comandos artisan, composer e npm
%:
	@:

##@ Ajuda

help: ## Mostra esta mensagem de ajuda
	@{ \
		printf '$(GREEN)Sistema de Bonificação - Comandos Disponíveis$(NC)\n'; \
		echo ''; \
		awk 'BEGIN {FS = ":.*##"; printf "\nUso:\n  make \033[36m<target>\033[0m\n"} /^[a-zA-Z_-]+:.*?##/ { printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2 } /^##@/ { printf "\n\033[1m%s\033[0m\n", substr($$0, 5) } ' $(MAKEFILE_LIST); \
	} | less -R

##@ Gerenciamento de Containers

up: ## Inicia os containers em background e gera os assets do frontend
	@printf "$(GREEN)Iniciando containers...$(NC)\n"
	$(COMPOSE) up -d
	@$(MAKE) assets
	@printf "$(GREEN)Containers iniciados\n! Aplicação rodando em: http://127.0.0.1:$(APP_PORT)$(NC)\n"

assets: ## Instala dependências do npm e gera o bundle do Vite (public/build)
	@printf "$(GREEN)Gerando assets do frontend...$(NC)\n"
	$(NODE_RUN) sh -c "npm install && npm run build"
	@printf "$(GREEN)Assets gerados em public/build!$(NC)\n"

down: ## Para os containers
	@printf "$(YELLOW)Parando containers...$(NC)\n"
	$(COMPOSE) down
	@printf "$(YELLOW)Containers parados!$(NC)\n"

build: ## Faz build das imagens
	@printf "$(GREEN)Efetuando build das imagens...$(NC)\n"
	$(COMPOSE) build --no-cache

rebuild: down build up ## Rebuild completo (down + build + up)

restart: ## Reinicia os containers
	@printf "$(YELLOW)Reiniciando containers...$(NC)\n"
	$(COMPOSE) restart
	@printf "$(GREEN)Containers reiniciados!$(NC)\n"

ps: ## Mostra o status dos containers
	$(COMPOSE) ps

status: ps ## Alias para ps

stats: ## Mostra o monitoramento dos containers
	$(COMPOSE) stats

##@ Logs

logs: ## Mostra logs de todos os containers
	$(COMPOSE) logs -f

logs-app: ## Mostra logs da aplicação (PHP-FPM)
	$(COMPOSE) logs -f app

logs-nginx: ## Mostra logs do servidor web
	$(COMPOSE) logs -f nginx

logs-db: ## Mostra logs do banco de dados
	$(COMPOSE) logs -f db

##@ Acesso aos Containers

shell: ## Acessa o shell do container da aplicação
	$(COMPOSE) exec app sh

db-shell: ## Acessa o shell do banco de dados (PostgreSQL)
	$(COMPOSE) exec db psql -U $(DB_USERNAME) -d $(DB_DATABASE)

##@ Laravel / Artisan

artisan: ## Executa comandos do artisan (ex: make artisan migrate)
	$(COMPOSE) exec app php artisan $(filter-out $@,$(MAKECMDGOALS))

key-generate: ## Gera a chave de criptografia da aplicação
	$(COMPOSE) exec app php artisan key:generate

migrate: ## Executa as migrations
	@printf "$(GREEN)Executando migrations...$(NC)\n"
	$(COMPOSE) exec app php artisan migrate

migrate-seed: ## Executa as migrations e os seeders
	@printf "$(GREEN)Executando migrations com seeders...$(NC)\n"
	$(COMPOSE) exec app php artisan migrate --seed

migrate-fresh: ## Recria o banco de dados (CUIDADO: Apaga dados!)
	@printf "$(RED)ATENÇÃO: Isso apagará todos os dados!$(NC)\n"
	@printf "$(YELLOW)Pressione ENTER para continuar ou Ctrl+C para cancelar...$(NC)"
	@read confirm
	$(COMPOSE) exec app php artisan migrate:fresh

seed: ## Executa os seeders
	@printf "$(GREEN)Populando banco de dados...$(NC)\n"
	$(COMPOSE) exec app php artisan db:seed

fresh: migrate-fresh seed ## Recria o banco e popula com dados iniciais

test: ## Executa os testes automatizados (PHPUnit)
	$(COMPOSE) exec app php artisan test

##@ Composer / Dependências

composer: ## Executa comandos do composer (ex: make composer require <pacote>)
	$(COMPOSE) exec app composer $(filter-out $@,$(MAKECMDGOALS))

install: ## Instala as dependências do Composer
	@printf "$(GREEN)Instalando dependências do PHP...$(NC)\n"
	$(COMPOSE) exec app composer install

##@ Limpeza e Cache

clean: ## Para os containers e remove volumes (CUIDADO: Apaga dados do banco!)
	@printf "$(RED)ATENÇÃO: Isso apagará os containers e os volumes de dados!$(NC)\n"
	@printf "$(YELLOW)Pressione ENTER para continuar ou Ctrl+C para cancelar...$(NC)"
	@read confirm
	$(COMPOSE) down -v

cache-clear: ## Limpa todos os caches do Laravel
	@printf "$(YELLOW)Limpando caches...$(NC)\n"
	$(COMPOSE) exec app php artisan cache:clear
	$(COMPOSE) exec app php artisan config:clear
	$(COMPOSE) exec app php artisan route:clear
	$(COMPOSE) exec app php artisan view:clear
	@printf "$(GREEN)Caches limpos!$(NC)\n"
