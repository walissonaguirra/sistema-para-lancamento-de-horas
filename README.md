# Sistema para Lançamento de Horas

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-18-4169E1?logo=postgresql&logoColor=white)
![Nginx](https://img.shields.io/badge/Nginx-Alpine-009639?logo=nginx&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![Tabler](https://img.shields.io/badge/Tabler-1.4-066FD1?logo=tabler&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)

Sistema para registro e acompanhamento de lançamento de horas trabalhadas. A aplicação permite que usuários autenticados cadastrem colaboradores, registrem pontos (data, entrada e saída) e gerem relatórios consolidados com filtros por período e colaborador, com exportação em Excel e PDF.

### Principais funcionalidades

- **Autenticação** — login, cadastro e recuperação de senha em layout Tabler centralizado
- **Perfil do usuário** — edição do próprio nome, e-mail e senha (com confirmação da senha atual)
- **Gestão de colaboradores** — cadastro, edição, busca e remoção; CPF com máscara e validação algorítmica (módulo 11)
- **Lançamento de pontos** — registro de jornadas com data, entrada e saída opcional; cálculo automático de horas trabalhadas, inclusive em viradas de dia
- **Relatórios** — filtro por período e colaborador, ordenação por data ou nome (asc/desc), paginação via AJAX
- **Exportação** — relatórios em Excel (XLSX) e PDF, baixados via AJAX com feedback de loading

### Stack e UX

- **Backend** — Laravel 13.8, PHP 8.3, PostgreSQL 18
- **UI** — [Tabler 1.4](https://tabler.io) sobre Bootstrap 5, ícones via `@tabler/icons-webfont`
- **Build** — Vite 8 + Sass
- **Interatividade** — vanilla JS modular sob `resources/js/lib/`:
  - `axios` para todas as requisições AJAX
  - `imask` para máscara de CPF
  - `flatpickr` (locale pt-br) para data e hora
  - `tom-select` para selects com busca
  - Modal Tabler para confirmação de ações destrutivas
  - Botões com feedback de loading durante requests
  - Paginação, busca e exclusão sem reload de página
- **i18n** — locale `pt_BR` por padrão, traduções customizadas em `lang/pt_BR/`
- **Exports** — `rap2hpoutre/fast-excel` (openspout) e `barryvdh/laravel-dompdf`

### Como iniciar a aplicação

#### 1. Clonar o repositório

```bash
git clone https://github.com/walissonaguirra/sistema-para-lancamento-de-horas.git
cd sistema-para-lancamento-de-horas
```

#### 2. Subir o ambiente

**Desenvolvimento:**

```bash
# Linux
make up

# Windows
docker compose -f compose.dev.yml up -d
```

**Produção:**

```bash
docker compose -f compose.prod.yml up -d
```

> [!WARNING]
> Ao alternar entre os ambientes (dev → prod ou prod → dev), é necessário reconstruir os containers:
> ```bash
> # Linux
> make rebuild
>
> # Windows
> docker compose -f compose.dev.yml down && docker compose -f compose.dev.yml up -d --build
> ```

#### 3. Rodar migrations e popular o banco

```bash
# Linux
make fresh

# Windows
docker compose -f compose.dev.yml exec app php artisan migrate:fresh --seed
```

O comando `fresh` recria o schema e executa os seeders, criando o usuário administrador, 10 colaboradores fictícios e ~20 dias úteis de pontos por colaborador ativo.

#### 4. Acessar a aplicação

A aplicação roda em [http://localhost:8000](http://localhost:8000). Após o seed, use as credenciais abaixo para logar:

| Campo | Valor |
|-------|-------|
| E-mail | `admin@empresa.com.br` |
| Senha | `password` |

#### 5. Construir os assets do frontend

Em desenvolvimento, rode o servidor do Vite em paralelo:

```bash
npm install
npm run dev
```

Para gerar o bundle de produção:

```bash
npm run build
```

#### 6. Executar os testes automatizados

```bash
# Linux
make test

# Windows
docker compose -f compose.dev.yml exec app php artisan test
```

#### 7. Parar os containers

```bash
# Linux
make down

# Windows
docker compose -f compose.dev.yml down
```

### Estrutura do domínio

| Tabela        | Colunas principais                                                                            |
|---------------|-----------------------------------------------------------------------------------------------|
| `users`       | id, name, email, password                                                                     |
| `employees`   | id, name, email, document (CPF), position, active                                             |
| `time_entries`| id, employee_id, date, clock_in, clock_out, notes                                             |

A FK `time_entries.employee_id` é configurada com `cascadeOnDelete`, então remover um colaborador remove também seus pontos.

### Ambiente de Desenvolvimento

O ambiente de desenvolvimento utiliza containers gerenciados via `docker` e `docker compose`. A configuração encontra-se no diretório `docker/` e é destinada exclusivamente para fins de desenvolvimento, não devendo ser utilizada em produção.

> Documentação detalhada: [docs/ambiente-de-desenvolvimento.md](docs/ambiente-de-desenvolvimento.md)

### Ambiente de Produção

O ambiente de produção utiliza imagens otimizadas via build multi-stage, sem ferramentas de desenvolvimento.

> Documentação detalhada: [docs/ambiente-de-producao.md](docs/ambiente-de-producao.md)

### Makefile

O projeto inclui um `Makefile` com comandos utilitários para gerenciamento de containers, migrations, testes, cache e outras tarefas comuns. Para listar todos os comandos disponíveis, execute `make help`.

<details>
<summary><strong>make help</strong></summary>

![Makefile_Help](docs/makefile_help.gif)

</details>

### Diferenciais

A seguir, como cada diferencial solicitado foi tratado — incluindo justificativa técnica para os três pontos em que houve divergência (Clean Architecture, jQuery e Vue.js).

#### Conventional commits e branching

Cada etapa do projeto é entregue em um commit isolado seguindo o padrão `<tipo>(<escopo>): <descrição>` — `feat(layout)`, `feat(employees)`, `test(reports)`, `refactor(welcome)`. O histórico em `git log --oneline` permite reconstruir a sequência de decisões sem abrir o diff. Pull requests também são organizados por escopo: a PR #1, por exemplo, agrega sete commits do tipo `test(*)` que cobrem auth, home, profile, employees, time-entries e reports.

#### CSS e Bootstrap via Tabler

A camada visual é construída sobre [Tabler 1.4](https://tabler.io), um framework de componentes administrativos baseado em Bootstrap 5. A escolha evita reescrever do zero navbar, cards, tabelas, formulários e modais — entregando uma UI consistente desde o primeiro commit. Customizações de tokens (cores, tipografia, espaçamento) ficam em `resources/sass/app.scss`, sobrescrevendo as variáveis do Bootstrap antes do `@import`. Ícones via `@tabler/icons-webfont`. O bundle é produzido pelo Vite com PostCSS, autoprefixer e minificação em produção.

#### JS modular + AJAX

Em vez de jQuery, a camada de interatividade é composta por módulos ES isolados sob `resources/js/lib/`, cada um cobrindo uma responsabilidade:

- **`axios`** para todas as requisições XHR (`POST` JSON, `PUT`, `DELETE`, paginação), com interceptors para o `X-CSRF-TOKEN` e tratamento de erros 422 (validation).
- **`imask`** para máscara de CPF aplicada via `data-attribute`.
- **`flatpickr`** (locale `pt`) para inputs de data e hora.
- **`tom-select`** para selects com busca incremental em listas de colaboradores.
- **Modal Tabler** para confirmação de ações destrutivas (exclusão).
- **Helper de loading** que troca o conteúdo do botão por um spinner durante o request.

Todos são importados pelo entrypoint do Vite e inicializados em `DOMContentLoaded`. Como o Vite faz *tree-shaking* nativo, apenas o que é referenciado vai para o bundle final.

#### Clean code

O código segue PSR-12 (linter Pint configurado no projeto) e algumas regras concretas que reduzem ruído e duplicação:

- **Controllers enxutos** — métodos HTTP curtos; validação extraída para um método privado `validated()` (em `EmployeeController`, o método aceita `?int $ignoreId` para reaproveitar as regras de `unique` entre `store` e `update`).
- **Regras de validação reutilizáveis** — CPF implementado como `App\Rules\Cpf` (algoritmo módulo 11, rejeita sequências repetidas) e aplicado declarativamente nos validators.
- **Accessors no model** — `TimeEntry::getWorkedHoursAttribute()` concentra o cálculo de horas trabalhadas, incluindo virada de dia (`22:00` → `06:00` retorna 8h). Mantém a lógica próxima do dado, sem duplicar nos controllers ou nas views.
- **Casts tipados** — `date` e `active` declarados em `casts()` para que view, validação e seed compartilhem o mesmo tipo PHP.
- **i18n centralizada** — mensagens de validação em `lang/pt_BR/validation.php` (inclui `validation.cpf`); nenhum texto fixo nos validators.
- **Padronização de resposta AJAX/HTML** — método privado `successResponse()` garante o mesmo contrato JSON (`{status, redirect, data?}`) para requisições AJAX e o mesmo redirect com flash session para requisições HTML.

#### Por que não Clean Architecture

A aplicação é um CRUD com regras de negócio pontuais (validação de CPF, cálculo de horas, normalização de filtros) e um único canal de entrada (UI web) sobre um único repositório (Postgres). Introduzir Use Cases, Repositories e DTOs duplicaria abstrações que o Eloquent (que já implementa o padrão Data Mapper sobre Active Record) e os Form Requests do Laravel cobrem nativamente, sem ganho mensurável em testabilidade — a suíte de feature tests (66 testes, 179 asserções) demonstra que controllers e models são exercitáveis ponta a ponta sem mocks. Caso o sistema evolua para múltiplos canais (API pública, jobs assíncronos, integração com sistemas externos), o caminho natural é primeiro extrair *Services* concentrando a regra de negócio e, somente quando houver mais de um adapter consumindo a mesma regra, introduzir as camadas adicionais — invertendo essa ordem se paga complexidade antes de existir o problema.

#### Por que não jQuery

jQuery resolvia inconsistências de DOM/CSS entre browsers e oferecia atalhos para AJAX antes do `fetch` existir. Hoje, as APIs nativas (`document.querySelector`, `addEventListener`, `classList`, `fetch`) e bibliotecas focadas (`axios`) cobrem os mesmos casos sem o custo de incluir uma dependência de ~30KB. O projeto usa módulos ES nativos transpilados pelo Vite, com HMR em desenvolvimento e *code-splitting* em build, e nenhuma das bibliotecas de UI usadas (Tabler, `flatpickr`, `tom-select`, `imask`, `axios`) tem jQuery como *peer dependency*. Adotar jQuery, portanto, traria uma camada legada redundante sem nenhum problema concreto sendo resolvido por ela.

#### Por que não Vue.js

Vue (e SPAs em geral) agregam valor quando a interface tem estado complexo no cliente, navegação interna entre rotas sem reload ou compartilhamento de estado entre componentes desacoplados. O Lançamento de Horas não apresenta nenhuma dessas características: cada tela é um formulário ou uma tabela paginada, com `submit` seguido de redirect + flash session sendo o fluxo natural do produto. Adotar Vue exigiria construir uma camada de API JSON (hoje o backend responde HTML e partials), um build separado para o frontend SPA, autenticação por token (Sanctum/JWT) e uma store para o estado — tudo isso sem nenhum requisito pedindo por isso. As funcionalidades dinâmicas que poderiam motivar Vue (busca incremental, paginação assíncrona, modal de confirmação, exclusão e exportação sem reload) foram resolvidas com Blade renderizado no servidor + módulos ES isolados, mantendo o tempo de primeira renderização baixo e o ciclo de manutenção dentro das convenções do Laravel.

#### Testes Unit/Feature

A suíte cobre os fluxos da aplicação com PHPUnit 12 + `RefreshDatabase` em SQLite `:memory:` — **66 testes** e **179 asserções**. As factories (`EmployeeFactory`, `TimeEntryFactory`, `UserFactory`) geram dados realistas (inclusive um CPF sintaticamente válido pelo algoritmo módulo 11) para os testes não dependerem de fixtures. A cobertura é:

- **Auth** — login com credenciais corretas e erradas, logout, redirect de `/` por estado de sessão, cadastro com confirmação de senha e unicidade de e-mail.
- **Dashboard** — contagens de colaboradores ativos/totais e de lançamentos do mês/dia, limite de 5 últimos pontos.
- **Perfil** — edição de nome/e-mail, troca de senha exigindo `current_password`, unicidade de e-mail ignorando o próprio usuário, resposta JSON em AJAX.
- **Colaboradores** — CRUD completo, validação de CPF, unicidade de e-mail/documento (com `ignore` no update), partial AJAX em `index`, cascade de `time_entries` ao excluir.
- **Lançamentos** — CRUD completo, validação de `date_format:H:i` e `after_or_equal:clock_in`, accessor `worked_hours` (inclusive virada de dia 22:00 → 06:00), filtro por colaborador.
- **Relatórios** — filtros normalizados (período padrão = mês corrente, `sort`/`direction` com fallback seguro), ordenação por data ou nome em `asc`/`desc`, partial AJAX, download XLSX e PDF com `content-disposition: attachment`.

#### Docker

A infraestrutura é containerizada com `docker compose`, dois arquivos separados por ambiente:

- **`compose.dev.yml`** — `app` (PHP-FPM com Composer e sincronização de UID/GID do host), `nginx` (porta 8000) e `db` (Postgres 18.4-alpine). Bind mount de todo o projeto para hot reload, healthcheck no PHP-FPM via `cgi-fcgi` consultando `pm.status_path = /status`, healthcheck no Postgres via `pg_isready`.
- **`compose.prod.yml`** — imagem multi-stage (stages `builder` → `production`), sem Composer nem ferramentas de build no runtime, código copiado para a imagem em vez de bind mount, configuração de PHP otimizada (`opcache`, `display_errors = Off`).

O `Makefile` na raiz centraliza os comandos do dia-a-dia (`make up`, `make migrate`, `make test`, `make fresh`) com resolução automática de `UID/GID` para evitar conflitos de permissão em Linux.
