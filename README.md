Saude+ Farmacia

Sistema web em PHP, SQL, JavaScript e CSS para controle inicial de medicamentos,
estoque, validade, indicadores da farmacia, administracao de usuarios e API interna
em JSON conectada ao banco MySQL.

Como acessar:

1. Inicie Apache e MySQL no XAMPP.
2. Abra `http://localhost/Sistema%20Farmacia/login.php`.
3. Entre com:
   - `admin` / `Admin@Saude2026!`
   - `farmacia` / `Farmacia@Saude2026!`

O perfil `admin` tem acesso ao menu `Administrador - Gestor`, onde pode criar,
editar e desativar usuarios. O perfil `farmacia` consulta o painel e a central,
sem permissao para alterar dados administrativos.

Estrutura atual:

- `assets/`: CSS, JavaScript e favicon.
- `api/`: portal visual da API e endpoints JSON autenticados usando o banco `saude_plus`.
- `database/`: SQL final do banco.
- `docs/`: documentacao, mapa de arquivos e API.
- `inc/`: configuracoes, funcoes compartilhadas e includes de layout.
- `*.php`: telas e endpoints principais do sistema.

Para entender a organizacao dos arquivos, consulte `docs/ESTRUTURA.md` e `docs/MAPA_ARQUIVOS.md`.

Primeira etapa implementada:

- Login com sessao e protecao CSRF.
- Painel principal com indicadores da farmacia.
- Central de medicamentos com busca e filtros.
- Cadastro, edicao, ficha e exclusao de medicamentos.
- Campo de uso regular no cadastro de medicamentos.
- Historico de entrada e saida de estoque.
- Preenchimento auxiliar por Registro ANVISA.
- Previsao de falta e sugestao de reposicao baseada no consumo e estoque minimo.
- Identificacao de baixo estoque, validade proxima, vencidos e controlados.
- Estrutura SQL para usuarios, medicamentos, movimentacoes e alertas.
- Banco padronizado com dados limpos de demonstracao.
- Administracao de usuarios com perfis.
- API interna para dashboard, medicamentos, detalhes e movimentacoes.
- API inteligente com saude do sistema, alertas, ranking de risco, previsao de falta, sugestao de reposicao e consulta ANVISA local.
- API com cadastro, edicao, inativacao/exclusao de medicamentos, usuarios para gestor e login por JSON.
- Identidade visual baseada em azul escuro, azul medio, verde turquesa, branco e cinza claro.
