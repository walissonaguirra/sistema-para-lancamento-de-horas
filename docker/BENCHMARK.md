# Benchmark da API

Guia para executar os testes de carga e visualizar os resultados de performance da API do Sistema de Bonificação.

## Pré-requisitos

- Aplicação rodando via Docker (`make up` ou equivalente)
- [k6](https://grafana.com/docs/k6/latest/set-up/install-k6/) instalado na máquina host

## Estrutura

| Arquivo | Descrição |
|---|---|
| `benchmark/benchmark.js` | Script k6 com o cenário de carga completo |
| `benchmark/benchmark-dashboard.html` | Dashboard HTML standalone para visualização dos resultados |

## Como rodar

Na raiz do projeto, com o Docker rodando:

```bash
k6 run benchmark/benchmark.js --summary-export=benchmark/resultado.json
```

### Variáveis de ambiente

É possível customizar a URL e as credenciais de acesso:

```bash
k6 run benchmark/benchmark.js \
  -e BASE_URL=http://127.0.0.1:8000/api \
  -e ADMIN_LOGIN=admin \
  -e ADMIN_SENHA=123456 \
  --summary-export=benchmark/resultado.json
```

| Variável | Padrão | Descrição |
|---|---|---|
| `BASE_URL` | `http://127.0.0.1:8000/api` | URL base da API |
| `ADMIN_LOGIN` | `admin` | Login do usuário administrador |
| `ADMIN_SENHA` | `123456` | Senha do usuário administrador |

## Cenário de carga

O script executa os seguintes estágios:

| Estágio | Duração | Usuários virtuais |
|---|---|---|
| Aquecimento | 30s | 0 → 10 |
| Carga normal | 1m | 10 → 30 |
| Pico | 30s | 30 → 50 |
| Resfriamento | 30s | 50 → 0 |

## Fluxo executado

Cada usuário virtual executa o seguinte fluxo por iteração:

1. **Login** — autentica e obtém o token (executado uma vez no setup)
2. **Listar funcionários** — `GET /funcionarios`
3. **Criar funcionário** — `POST /funcionarios` (dados únicos por iteração)
4. **Buscar funcionário** — `GET /funcionarios/{id}`
5. **Atualizar funcionário** — `PUT /funcionarios/{id}`
6. **Criar movimentações** — `POST /funcionarios/{id}/movimentacoes` (entrada e saída)
7. **Listar movimentações** — `GET /funcionarios/{id}/movimentacoes`
8. **Deletar funcionário** — `DELETE /funcionarios/{id}` (cleanup automático)
9. **Relatório** — `GET /relatorio`

> O funcionário criado durante o teste é deletado ao final de cada iteração, então o banco não acumula dados de teste.

## Thresholds (limites)

O k6 falhará (exit code != 0) se algum destes limites for ultrapassado:

| Métrica | Limite |
|---|---|
| `http_req_duration` p95 | < 1000ms |
| `http_req_failed` | < 5% |
| `dur_funcionarios_list` p95 | < 800ms |
| `dur_funcionarios_create` p95 | < 800ms |
| `dur_movimentacoes_create` p95 | < 1000ms |
| `dur_relatorio` p95 | < 1000ms |
| `errors` | < 5% |

## Visualizando os resultados

### Terminal

Ao final da execução, o k6 exibe um resumo no terminal com tempo médio, p90 e p99 por endpoint.

### Dashboard HTML

1. Abra o arquivo `benchmark/benchmark-dashboard.html` no navegador
2. Cole o conteúdo do arquivo `benchmark/resultado.json` na área de texto
3. Clique em **Carregar JSON**
4. Os gráficos e tabela serão atualizados automaticamente

O dashboard exibe:

- Tempo médio por endpoint
- Percentis p90 e p99
- Throughput estimado por endpoint
- Tabela detalhada com status (verde/amarelo/vermelho) baseado nos thresholds

### Exportar como PDF

Clique no botão **Salvar como PDF** no dashboard para gerar um print limpo (os campos de input são ocultados na impressão).
