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

- **a) Saídas de `curl -I` e diferença entre 301 e 302:**
  - `/frota`:
    ```text
    HTTP/1.1 301 Moved Permanently
    Location: /veiculos
    ```
  - `/inicio`:
    ```text
    HTTP/1.1 302 Found
    Location: /
    ```
  - **Diferença:** O código **301 (Moved Permanently)** indica mudança definitiva de endereço — navegadores armazenam o redirecionamento em cache e mecanismos de busca transferem a indexação para a nova URL. O código **302 (Found)** indica redirecionamento temporário — o navegador continua consultando a URL original nas próximas requisições.
  - **Por que `/frota` merece 301:** Porque `/frota` representa um endereço antigo/legado que foi substituído definitivamente por `/veiculos` na estrutura do sistema.

- **b) Saída de `curl -i` para `/manutencao` e o que mudou:**
  - ```text
    HTTP/1.1 503 Service Unavailable
    Content-Type: text/html; charset=utf-8
    ```
  - **O que mudou em relação ao sábado:** O status HTTP continua sendo **503**, mas o `Content-Type` mudou de `text/plain` (texto puro retornado pela closure) para `text/html; charset=utf-8`, entregando uma página HTML completa renderizada pelo Blade com o layout do sistema.

- **c) Quando usar `Route::view` e quando usar um controller:**
  - **`Route::view`:** Deve ser usado para páginas estáticas ou institucionais que apenas exibem uma template Blade, no máximo recebendo dados fixos simples na própria rota (como `/sobre` e `/manutencao`), sem lógica de negócio.
  - **Controller:** Deve ser usado quando a rota exige processamento dinâmico antes de
## Tarefa 04 — Uma rota, vários verbos

- **a) Testes em `/contato` (navegador e `curl`):**
  - **Navegador:** Ao enviar o formulário vazio, a validação bloqueia o envio e exibe a mensagem de erro abaixo do campo (`O campo mensagem é obrigatório.`). Ao preencher 10 ou mais caracteres e enviar, a página redireciona de volta e exibe a mensagem flash `Mensagem recebida!`.
  - **`curl -i -X DELETE http://127.0.0.1:8000/contato`:** `HTTP/1.1 405 Method Not Allowed`
  - **`curl -i -X POST http://127.0.0.1:8000/contato`:** `HTTP/1.1 419 Page Expired`

- **b) Saídas em `/eco` e por que o `PUT` não chegou à closure:**
  - **`curl -i "http://127.0.0.1:8000/eco?x=1"`:**
    ```text
    HTTP/1.1 200 OK
    {"verbo":"GET","dados":{"x":"1"}}
    ```
  - **`curl -i -X PUT http://127.0.0.1:8000/eco`:**
    ```text
    HTTP/1.1 419 Page Expired
    ```
  - **Por que o `PUT` não chegou à closure:** Embora `Route::any` aceite qualquer verbo HTTP no roteamento, todas as rotas de `routes/web.php` passam pelo grupo de middleware `web`, que ativa a verificação de token **CSRF** para métodos que alteram estado (`POST`, `PUT`, `PATCH`, `DELETE`). Como o `curl` não enviou token CSRF nem sessão válida, o middleware interrompeu a requisição com `419` antes de executar a closure.

- **c) Por que `DELETE` deu `405` e `POST` deu `419`:**
  - O **`DELETE`** falhou ainda na camada de **roteamento**: como `/contato` foi registrada com `Route::match(['get', 'post'], ...)`, o verbo `DELETE` não é permitido para essa URI e o Laravel devolve **`405 Method Not Allowed`** antes mesmo de rodar os middlewares da rota.
  - O **`POST`** é um verbo permitido na definição da rota, então o roteador aceitou a requisição e a entregou ao grupo de middleware `web`, onde a validação do token CSRF falhou e retornou **`419 Page Expired`**.

## Tarefa 05 — Parâmetros para o controller

- **a) Resultados das quatro URLs testadas:**
  - `/veiculos/0/simular` → `200 OK`, exibindo a simulação do Uno com `1 h` (padrão) e total de `R$ 5,00`.
  - `/veiculos/0/simular/2.5` → `200 OK`, exibindo a simulação do Uno com `2.5 h` e total de `R$ 12,50`.
  - `/veiculos/0/simular/2.5?formato=json` → `200 OK` com JSON `{"veiculo":"Uno","placa":"ABC1D23","quantidade":2.5,"total":12.5}`.
  - `/veiculos/99/simular/2` → `404 Not Found` (`abort(404)` disparado por não haver veículo no índice `99`).
- **b) Como os parâmetros chegam ao método e de onde vem o `Request`:**
  - Os segmentos `{indice}` e `{quantidade?}` da URL são extraídos pelo roteador e entregues posicionalmente aos parâmetros `int $indice` e `float $quantidade` (que assume `1` quando omitido).
  - O `Request $request` não vem da URL: ele é injetado automaticamente pelo Service Container do Laravel (injeção de dependência pelo type-hint `Illuminate\Http\Request`), dando acesso à query string `?formato=json`.
- **c) Erro ao remover o valor padrão `= 1`:**
  - Mensagem: `ArgumentCountError: Too few arguments to function App\Http\Controllers\VeiculoController::simular(), 2 passed ... and exactly 3 expected`.
  - Isso acontece porque `{quantidade?}` na rota é opcional — quando a URL `/veiculos/0/simular` é acessada sem o último segmento, o Laravel chama `simular` passando apenas `$request` e `$indice`, mas o PHP exige 3 argumentos obrigatórios se não houver valor padrão na assinatura.
## Tarefa 06 — Agrupando as rotas
- **a) Saída do `git diff` entre o mapa de rotas e o que mudou:**
  ```diff
  -  GET|HEAD   / .................................................... inicio › routes/web.php:8
  -  GET|POST|HEAD contato ......................................... contato › routes/web.php:36
  +  GET|HEAD   / .................................................... inicio › PaginaController@inicio
  +  GET|POST|HEAD contato ......................................... contato › PaginaController@contato
  Mudaram apenas as ações das rotas / (inicio) e /contato (contato), que deixaram de ser closures declaradas em routes/web.php e passaram a apontar para PaginaController@inicio e PaginaController@contato. Todas as rotas de veiculos mantiveram os mesmos verbos HTTP, caminhos, nomes e ações.

- **b) O que deixou de se repetir e contagem de linhas de routes/web.php:

Deixaram de se repetir a classe VeiculoController::class, o prefixo de URL /veiculos e o prefixo de nome veiculos. nas 6 rotas de veículos, além de PaginaController::class nas rotas institucionais.

Linhas do routes/web.php: 99 linhas antes → 43 linhas depois.
## Tarefa 07 — Uma área administrativa
- **a) Saída de `php artisan route:list --path=admin`:**
  ```text
  GET|HEAD   admin .......................... admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda ............................................. admin.ajuda
  POST       admin/limpar ................... admin.limpar › AdminController@limpar

- **b) Fluxo de cadastro, painel, limpeza e listagem:

Cadastro de dois itens: Ao cadastrar dois veículos em /veiculos/novo (um carro e uma moto), ambos foram salvos na chave veiculos da sessão e passaram a ser exibidos na listagem /veiculos junto aos 3 veículos fixos.

Abertura do painel (/admin): O painel mostrou o total de 2 veículos cadastrados na sessão e a divisão por tipo (Carro: 1, Moto: 1).

Limpeza (POST /admin/limpar): Ao clicar em "Limpar cadastros", session()->forget('veiculos') apagou os registros temporários e redirecionou de volta para /admin com a mensagem Cadastros apagados. e total 0.

Reabertura da lista (/veiculos): A listagem voltou a mostrar apenas os 3 veículos fixos iniciais (Uno, Biz e Gol).

- **c) Efeito de remover o ponto em name('admin.'):

No route:list --path=admin, os nomes das rotas perderam o separador e ficaram concatenados como adminpainel, adminlimpar e adminajuda.

Ao abrir o site no navegador, o menu lançou RouteNotFoundException: Route [admin.painel] not defined, pois route('admin.painel') procura pelo nome com ponto.

## Tarefa 08 — Do grupo ao resource

- **a) Saída de `php artisan route:list --name=veiculos` e efeito de remover `->parameters()`:**
  ```text
  GET|HEAD   veiculos ............................. veiculos.index › VeiculoController@index
  POST       veiculos ............................. veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/create .................... veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/json .......................... veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/{indice} ...................... veiculos.show › VeiculoController@show
  GET|HEAD   veiculos/{indice}/simular/{quantidade?}  veiculos.simular › VeiculoController@simular

  Sem o ->parameters(['veiculos' => 'indice']), o Laravel singulariza automaticamente o nome do recurso para {veiculo} (gerando veiculos/{veiculo}).

  b) Link "Cadastrar" no menu e curl -I /veiculos/novo:

O link "Cadastrar" continuou funcionando sem alteração na view porque usa route('veiculos.create'), que resolve dinamicamente o novo endereço /veiculos/create.

Saída de curl -I http://127.0.0.1:8000/veiculos/novo:
HTTP/1.1 301 Moved Permanently
Location: /veiculos/create

c) Resultado de /veiculos/abc antes e depois do Route::pattern:

Antes: retornou HTTP/1.1 500 Internal Server Error (TypeError: VeiculoController::show(): Argument #1 ($indice) must be of type int, string given), pois {indice} aceitava texto e passava "abc" para o controller.

Depois: retornou HTTP/1.1 404 Not Found (tratado pelo Route::fallback), pois Route::pattern('indice', '[0-9]+') restringe o parâmetro apenas a dígitos.

Por que aconteceu agora e não no sábado: No sábado, a rota show tinha ->whereNumber('indice') declarado manualmente; ao trocar por Route::resource, a restrição local deixou de existir até ser configurada globalmente com Route::pattern.

d) Posição do redirecionamento /veiculos/novo em relação ao resource:

Antes do Route::pattern: precisava ficar acima do Route::resource porque veiculos/{indice} capturava "novo" como string antes de alcançar o redirecionamento.

Depois do Route::pattern: não precisa mais ficar acima — movendo para baixo do resource, curl -I /veiculos/novo continuou retornando 301 Moved Permanently, pois "novo" não casa com [0-9]+ e a rota show é ignorada.
```

## Tarefa 09 — Vagas somente para consulta

**a)** Mapa de `php artisan route:list --name=vagas` previsto pela declaração do resource:

```text
GET|HEAD   vagas          vagas.index   VagaController@index
GET|HEAD   vagas/{vaga}   vagas.show    VagaController@show
```

**b)** Para criar as mesmas quatro rotas de veículos com a outra forma, uso `->except(['edit', 'update', 'destroy'])`, mantendo o `parameters`. Para vagas, basta `->only(['index', 'show'])`. Escolho a forma que deixa mais claro o conjunto permitido; neste caso, only é mais curto para vagas.

**c)** GET /vagas/create combina com `vagas.show`. O parâmetro recebe “create”, que não existe nas chaves 1 a 3, e o controller usa abort(404). Registrar sete rotas anunciaria operações de escrita que o catálogo não oferece.

## Tarefa 10 — Cache, mapa final e perguntas

## Perguntas de revisão (1 a 12)
```[cite: 4, 15]