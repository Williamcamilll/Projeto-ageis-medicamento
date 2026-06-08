# API Interna

A API usa o mesmo banco MySQL `saude_plus` e a mesma sessao de login do sistema web. Primeiro entre pelo navegador em `login.php`; depois os endpoints em `api/` retornam JSON.

## Endpoints

- `GET /api/index.php`: status da API, conexao do banco, usuario autenticado e rotas disponiveis.
- `GET /api/catalog.php`: catalogo tecnico em JSON com grupos, parametros e exemplos.
- `GET /api/health.php`: saude da API, sessao, conexao e contagem das tabelas.
- `GET /api/dashboard.php`: indicadores do painel, baixo estoque, validade proxima, previsao de reposicao, consumo e ultimas movimentacoes.
- `GET /api/inteligencia.php`: ranking inteligente com risco, previsao de falta, sugestao de reposicao e recomendacoes.
- `GET /api/alertas.php`: alertas ativos de estoque, validade, vencidos e controlados.
- `GET /api/sugestoes.php`: lista pronta de recomendacoes operacionais.
- `GET /api/medicamentos.php`: lista medicamentos com filtros opcionais.
- `POST /api/medicamentos.php`: cadastra medicamento via JSON.
- `GET /api/medicamento.php?id=1`: detalhe de um medicamento e suas movimentacoes recentes.
- `PUT /api/medicamento.php?id=1`: edita medicamento via JSON.
- `DELETE /api/medicamento.php?id=1`: inativa medicamento; `hard=1` exclui definitivamente.
- `GET /api/anvisa.php?registro=123456789001`: consulta auxiliar por registro ANVISA na base local.
- `GET /api/usuarios.php`: lista usuarios sem senhas, somente para gestor.
- `POST /api/login.php`: login por API com sessao PHP.
- `GET /api/movimentacoes.php`: historico de entrada e saida.
- `POST /api/movimentacoes.php`: registra entrada ou saida e atualiza estoque.

No navegador, use o caminho completo do projeto:

```text
http://localhost/Sistema%20Farmacia/api/dashboard.php
http://localhost/Sistema%20Farmacia/api/inteligencia.php
http://localhost/Sistema%20Farmacia/api/alertas.php
http://localhost/Sistema%20Farmacia/api/sugestoes.php
http://localhost/Sistema%20Farmacia/api/medicamentos.php
http://localhost/Sistema%20Farmacia/api/medicamento.php?id=1
http://localhost/Sistema%20Farmacia/api/movimentacoes.php
```

Todas as respostas incluem `meta` com versao, horario e `request_id`.

## Pagina Visual

Abra no navegador:

```text
http://localhost/Sistema%20Farmacia/api/index.php
```

Essa pagina funciona como um portal da API, com status do banco, grupos de endpoints, botoes para abrir JSON e copiar links.

## Filtros de Medicamentos

Exemplo:

```text
/api/medicamentos.php?q=amoxicilina&risco=baixo_estoque
```

Campos aceitos:

- `q`: busca por nome, principio ativo, categoria, fabricante, fornecedor, lote ou localizacao.
- `status`: `ATIVO`, `EM FALTA` ou `INATIVO`.
- `categoria`: nome da categoria cadastrada.
- `risco`: `baixo_estoque`, `vencendo`, `vencido`, `controlado` ou `uso_regular`.
- `limit`: quantidade maxima de registros.
- `offset`: inicio da paginacao.

## Inteligencia

Exemplo:

```text
/api/inteligencia.php?min_score=30&limit=10
```

Campos principais:

- `risco.score`: nota de 0 a 100 calculada por estoque, validade, consumo, reposicao e controlado.
- `risco.prioridade`: `Critica`, `Alta`, `Media` ou `Baixa`.
- `risco.recomendacoes`: acoes sugeridas para a equipe.
- `inteligencia.dias_ate_faltar`: previsao de falta baseada no consumo registrado.
- `inteligencia.sugestao_reposicao`: quantidade sugerida para retornar ao estoque minimo.

## Alertas

Exemplo:

```text
/api/alertas.php?tipo=ESTOQUE&limit=20
```

Tipos comuns: `VENCIDO`, `VALIDADE`, `ESTOQUE` e `CONTROLADO`.

## ANVISA Local

Exemplo:

```text
/api/anvisa.php?registro=123456789001
```

A consulta usa primeiro o banco `saude_plus`. Se nao encontrar, usa um catalogo local de demonstracao.

## Registrar Movimentacao

Enviar JSON para `POST /api/movimentacoes.php`:

```json
{
  "medicamento_id": 1,
  "tipo": "SAIDA",
  "quantidade": 2,
  "motivo": "Dispensacao",
  "observacao": "Baixa registrada pela API"
}
```

Somente usuarios com permissao de gestor podem registrar movimentacoes. A resposta nunca retorna senhas de usuarios.

## Cadastrar Medicamento

Enviar JSON para `POST /api/medicamentos.php`:

```json
{
  "nome": "Ibuprofeno",
  "categoria": "Anti-inflamatorio",
  "principio_ativo": "Ibuprofeno",
  "dosagem": "600 mg",
  "apresentacao": "Comprimido",
  "estoque": 40,
  "estoque_minimo": 15,
  "preco": 12.50
}
```

## Editar Medicamento

Enviar JSON para `PUT /api/medicamento.php?id=1`:

```json
{
  "estoque_minimo": 25,
  "localizacao": "Prateleira A2"
}
```

## Inativar ou Excluir Medicamento

Por padrao, `DELETE /api/medicamento.php?id=1` apenas inativa o cadastro.

Para excluir definitivamente:

```text
/api/medicamento.php?id=1&hard=1
```

## Login por API

Enviar JSON para `POST /api/login.php`:

```json
{
  "username": "admin",
  "password": "Admin@Saude2026!"
}
```

O retorno cria a sessao PHP usada pelos outros endpoints.

## Banco Indisponivel

Se o MySQL do XAMPP estiver parado ou com erro, os endpoints retornam JSON com status `503` e a mensagem:

```json
{
  "ok": false,
  "error": "Falha ao acessar o banco de dados. Verifique se o MySQL do XAMPP esta ativo."
}
```
