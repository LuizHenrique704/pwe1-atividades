# Respostas — Atividade Final da Revisão

## Tarefa 01 — Ponto de partida

- **a)** Não copiamos o `vendor` porque ele contém pacotes de terceiros pesados que podem ser reinstalados a qualquer momento via `composer.json`/`composer.lock` (e não são versionados no Git). Não copiamos o `.env` porque ele guarda configurações sensíveis e específicas de cada ambiente/máquina. O `composer install` baixa e instala todas as dependências exatas do projeto listadas no `composer.lock`, e o `php artisan key:generate` gera uma nova chave criptográfica (`APP_KEY`) no `.env` para proteger sessões, cookies e dados criptografados.
- **b)** Pelo `rotas-antes.txt`, o projeto possui **12 rotas** ao todo:
  - **6 atendidas por closure:** `/`, `/sobre`, `/status`, `/simular/{quantidade}`, `/manutencao` e a rota de `fallback`.
  - **5 atendidas por controller (`VeiculoController`):** `veiculos.index`, `veiculos.create`, `veiculos.store`, `veiculos.json` e `veiculos.show`.
  - **1 atendida pelo `RedirectController` interno do Laravel:** `/inicio` (criada com `Route::redirect`).
- **c)** Não foi necessário terminar nada do sábado letivo: a listagem, o detalhe e o cadastro de veículos já estavam completos e funcionando.

## Tarefa 02 — Lendo o mapa de rotas

a)
ANY        inicio .................................................................................................................. atalho › Illuminate\Routing › RedirectController
  POST       veiculos ........................................................................................................................ veiculos.store › VeiculoController@store

                                                                                                                                                                     Showing [2] routes


  GET|HEAD   veiculos ........................................................................................................................ veiculos.index › VeiculoController@index
  POST       veiculos ........................................................................................................................ veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json ..................................................................................................................... veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo ................................................................................................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} ................................................................................................................. veiculos.show › VeiculoController@show

                                                                                                                                                                     Showing [5] routes


  GET|HEAD   veiculos ........................................................................................................................ veiculos.index › VeiculoController@index
  POST       veiculos ........................................................................................................................ veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json ..................................................................................................................... veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo ................................................................................................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} ................................................................................................................. veiculos.show › VeiculoController@show

                                                                                                                                                                     Showing [5] routes


  GET|HEAD   / .............................................................................................................................................. inicio › routes/web.php:7
             ⇂ web
  ANY        inicio .................................................................................................................. atalho › Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   manutencao ................................................................................................................................ manutencao › routes/web.php:31
             ⇂ web
  GET|HEAD   simular/{quantidade} ......................................................................................................................... simular › routes/web.php:21
             ⇂ web
  GET|HEAD   sobre .......................................................................................................................................... sobre › routes/web.php:11
             ⇂ web
  GET|HEAD   status ........................................................................................................................................ status › routes/web.php:14
             ⇂ web
  GET|HEAD   veiculos ........................................................................................................................ veiculos.index › VeiculoController@index
             ⇂ web
  POST       veiculos ........................................................................................................................ veiculos.store › VeiculoController@store
             ⇂ web
  GET|HEAD   veiculos/json ..................................................................................................................... veiculos.json › VeiculoController@json
             ⇂ web
  GET|HEAD   veiculos/novo ................................................................................................................. veiculos.create › VeiculoController@create
             ⇂ web
  GET|HEAD   veiculos/{indice} ................................................................................................................. veiculos.show › VeiculoController@show
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} .................................................................................................................................. routes/web.php:42
             ⇂ web

b) Diferença entre --name e --path (e comparação nas suas saídas):

O filtro --name busca rotas pelo nome interno definido com ->name(...) (ex.: veiculos.index, veiculos.create).

O filtro --path busca rotas pelo caminho da URL (URI) (ex.: veiculos, veiculos/novo, veiculos/{indice}).

Por que deram o mesmo resultado agora: No seu routes/web.php atual, as duas buscas retornam as mesmas 5 rotas (veiculos.index, veiculos.create, veiculos.store, veiculos.json e veiculos.show) porque todas as rotas que contêm veiculos na URL também receberam nomes começando com veiculos.. Eles dariam resultados diferentes se houvesse, por exemplo, uma rota Route::redirect('/veiculos/antigo', '/veiculos') sem nome (apareceria em --path=veiculos, mas não em --name=veiculos) ou uma rota /frota com ->name('veiculos.frota') (apareceria em --name=veiculos, mas não em --path=veiculos).

c) Middleware exibido no -v e 3 recursos que dependem dele:

Nas rotas do web.php, o -v exibe o grupo de middleware web.

Três recursos já usados no cadastro do sábado (R08) que dependem desse middleware:

Sessão (session()): salvar a lista de veículos cadastrados ($request->session()->push('veiculos', ...)) e exibir mensagens flash (->with('sucesso', ...)).

Proteção CSRF (@csrf): validar o token de segurança no envio do formulário POST /veiculos.

Erros de validação e dados antigos (@error e old()): compartilhar os erros de validação na sessão (ShareErrorsFromSession) quando o formulário falha e redireciona de volta.

## Tarefa 03 — Route::view e redirecionamento permanente
## Tarefa 04 — Uma rota, vários verbos
## Tarefa 05 — Parâmetros para o controller
## Tarefa 06 — Agrupando as rotas
## Tarefa 07 — Uma área administrativa
## Tarefa 08 — Do grupo ao resource
## Tarefa 09 — Um segundo resource, só de leitura
## Tarefa 10 — Cache, mapa final e perguntas

## Perguntas de revisão (1 a 12)
```[cite: 4, 15]