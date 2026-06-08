# Estrutura do Projeto

Este projeto usa PHP procedural com MySQL no XAMPP. A estrutura foi mantida simples para facilitar a entrega da primeira fase e permitir evolucao futura.

## Pastas

- `assets/`: arquivos de interface.
  - `style.css`: estilos globais, dashboard, formularios, tabelas e responsividade.
  - `app.js`: interacoes da interface, filtros, menu responsivo, senha e consulta ANVISA local.
  - `favicon.svg`: icone do sistema.
- `api/`: endpoints JSON conectados ao mesmo banco do sistema.
  - `bootstrap.php`: base da API, resposta JSON, validacao de metodo e sessao.
  - `index.php`: portal visual da API e indice JSON.
  - `catalog.php`: catalogo tecnico dos endpoints.
  - `health.php`: saude da API, banco e contagens.
  - `dashboard.php`: dados consolidados do painel.
  - `inteligencia.php`: ranking de risco, previsao e recomendacoes.
  - `alertas.php`: alertas ativos em JSON.
  - `sugestoes.php`: sugestoes operacionais prontas.
  - `medicamentos.php`: lista filtravel de medicamentos.
  - `medicamento.php`: detalhe de um medicamento.
  - `anvisa.php`: consulta auxiliar por registro ANVISA.
  - `usuarios.php`: lista usuarios para gestores.
  - `login.php`: login por API.
  - `movimentacoes.php`: historico e registro de entrada/saida.
- `database/`: banco de dados.
  - `farmacia.sql`: dump final limpo da base `saude_plus`.
- `inc/`: base compartilhada do sistema.
  - `config.php`: configuracoes do app e do banco.
  - `functions.php`: conexao, seed, regras de negocio, consultas e helpers.
  - `head.php`, `topbar.php`, `footer.php`: partes comuns do layout.
- `docs/`: documentacao do projeto.
  - `README.md`: entrada da documentacao.
  - `MAPA_ARQUIVOS.md`: inventario dos arquivos e pastas.
  - `API.md`: endpoints JSON.
  - `ESTRUTURA.md`: este documento.

## Telas e Endpoints

- `index.php`: redireciona para login ou painel.
- `login.php` / `logout.php`: autenticacao e encerramento de sessao.
- `dashboard.php`: painel principal com indicadores, alertas, consumo e previsao.
- `medicamentos.php`: central de medicamentos, filtros e acoes.
- `medicamento.php`: ficha detalhada do medicamento.
- `medicamento_novo.php` / `medicamento_editar.php`: cadastro e edicao.
- `movimentacoes.php`: entrada e saida de estoque.
- `usuarios.php`, `usuario_novo.php`, `usuario_editar.php`: administracao de usuarios.
- `anvisa_lookup.php`: preenchimento auxiliar por registro ANVISA usando dados locais.
- `api/*.php`: API interna em JSON. Exige login ativo no sistema.

## API Interna

A documentacao dos endpoints esta em `docs/API.md`.

Rotas principais:

- `GET /api/index.php`
- `GET /api/catalog.php`
- `GET /api/health.php`
- `GET /api/dashboard.php`
- `GET /api/inteligencia.php`
- `GET /api/alertas.php`
- `GET /api/sugestoes.php`
- `GET /api/medicamentos.php`
- `POST /api/medicamentos.php`
- `GET /api/medicamento.php?id=1`
- `PUT /api/medicamento.php?id=1`
- `DELETE /api/medicamento.php?id=1`
- `GET /api/anvisa.php?registro=123456789001`
- `GET /api/usuarios.php`
- `POST /api/login.php`
- `GET /api/movimentacoes.php`
- `POST /api/movimentacoes.php`

## Banco de Dados

Banco: `saude_plus`

Tabelas principais:

- `usuarios`
- `categorias`
- `fornecedores`
- `medicamentos`
- `movimentacoes_estoque`
- `alertas`

Credenciais padrao:

- `admin` / `Admin@Saude2026!`
- `farmacia` / `Farmacia@Saude2026!`
