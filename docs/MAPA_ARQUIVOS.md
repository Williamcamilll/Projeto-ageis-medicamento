# Mapa de Arquivos

Este mapa explica a estrutura atual do sistema `saude+ farmacia`.

## Raiz do projeto

As paginas PHP principais ficam na raiz para manter URLs simples no XAMPP.

- `index.php`: entrada do sistema; redireciona para login ou painel.
- `login.php` / `logout.php`: autenticacao.
- `dashboard.php`: painel principal.
- `medicamentos.php`: central de estoque.
- `medicamento.php`: ficha detalhada.
- `medicamento_novo.php` / `medicamento_editar.php`: cadastro e edicao.
- `movimentacoes.php`: entrada e saida de estoque.
- `usuarios.php`, `usuario_novo.php`, `usuario_editar.php`: administracao.
- `sobre.php`: explicacao visual do projeto.
- `anvisa_lookup.php`: consulta auxiliar usada pelo JavaScript dos formularios.

## Pastas

- `api/`: endpoints JSON e portal visual da API.
- `assets/`: CSS, JavaScript e favicon.
- `database/`: SQL final do banco.
- `docs/`: documentacao tecnica e mapa de arquivos.
- `inc/`: configuracao, funcoes compartilhadas e partes comuns de layout.

## Arquivos mantidos na raiz de proposito

Os arquivos de tela continuam na raiz porque os links do sistema apontam para eles diretamente, por exemplo `dashboard.php`, `medicamentos.php` e `usuarios.php`. Mover esses arquivos exigiria reescrever rotas, links, redirects e includes.

## Arquivos que nao devem ser removidos

- `anvisa_lookup.php`: ainda e chamado por `assets/app.js`.
- `docs/ESTRUTURA.md`: ainda e linkado pela pagina `sobre.php`.
- `api/bootstrap.php`: base compartilhada de todos os endpoints.
