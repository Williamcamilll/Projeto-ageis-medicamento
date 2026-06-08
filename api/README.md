# API

Esta pasta contem a API interna em JSON do sistema.

## Base

- `bootstrap.php`: carrega as funcoes do sistema, padroniza respostas JSON, autentica sessao, valida permissoes e registra o catalogo de endpoints.
- `index.php`: portal visual da API e indice JSON.
- `catalog.php`: catalogo tecnico em JSON.
- `health.php`: checagem de sessao, banco e tabelas.

## Endpoints principais

- `dashboard.php`: indicadores do painel.
- `inteligencia.php`: ranking de risco e previsoes.
- `sugestoes.php`: recomendacoes operacionais.
- `alertas.php`: alertas ativos.
- `medicamentos.php`: lista e cadastro.
- `medicamento.php`: detalhe, edicao e inativacao/exclusao.
- `movimentacoes.php`: historico e registro de entrada/saida.
- `usuarios.php`: listagem para gestor.
- `login.php`: login por JSON.
- `anvisa.php`: consulta local por registro ANVISA.

Todos os endpoints, exceto login, exigem sessao autenticada.
