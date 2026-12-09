# Respostas: Atividade final da revisão

Nome: Luiz Henrique de Sousa Vieira  
Tema: 08 — Estacionamento  
Pasta: `revisao-laravel-tema`

---

## Tarefa 01: o ponto de partida

a) **Por que não copiar o `vendor` e o `.env`? O que fazem o `composer install` e o `key:generate`?**  
A pasta `vendor/` contém todas as dependências baixadas pelo Composer e é pesada demais para copiar ou versionar; ela é recriada em qualquer máquina a partir de `composer.json` e `composer.lock` ao rodar `composer install`. Já o `.env` guarda configurações locais e sensíveis da máquina (como `APP_KEY`, banco e modo de debug), não devendo ser compartilhado; copiamos `.env.example` para `.env` e rodamos `php artisan key:generate` para gerar uma nova chave de criptografia exclusiva para essa cópia do projeto.

b) **Pelo `rotas-antes.txt`: quantas rotas o projeto tem? Quais são atendidas por closure e quais por controller?**  
O projeto parte com **12 rotas**:
- **6 rotas atendidas por closure (`routes/web.php`):** `/` (`inicio`), `/sobre` (`sobre`), `/status` (`status`), `/simular/{quantidade}` (`simular`), `/manutencao` (`manutencao`) e a rota de fallback `/{fallbackPlaceholder}`.
- **1 rota atendida por controller interno do Laravel (`RedirectController`):** `/inicio` (`atalho`).
- **5 rotas atendidas por `VeiculoController`:** `/veiculos` (`veiculos.index`), `POST /veiculos` (`veiculos.store`), `/veiculos/json` (`veiculos.json`), `/veiculos/novo` (`veiculos.create`) e `/veiculos/{indice}` (`veiculos.show`).

c) **Se você precisou terminar algo do sábado, diga o quê.**  
Não foi necessário completar nenhuma funcionalidade do sábado: lista (`R05`), detalhe (`R06`) e cadastro com sessão (`R08`) já estavam implementados e funcionando em `sabado-letivo/`.

---

## Tarefa 02: lendo o mapa de rotas

a) **As quatro saídas:**

`php artisan route:list --except-vendor --method=POST`
```text
  ANY        inicio ......................................... atalho › Illuminate\Routing › RedirectController
  POST       veiculos ....................................... veiculos.store › VeiculoController@store

                                                             Showing [2] routes
```

`php artisan route:list --except-vendor --name=veiculos`
```text
  GET|HEAD   veiculos ....................................... veiculos.index › VeiculoController@index
  POST       veiculos ....................................... veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .............................. veiculos.show › VeiculoController@show

                                                             Showing [5] routes
```

`php artisan route:list --except-vendor --path=veiculos`
```text
  GET|HEAD   veiculos ....................................... veiculos.index › VeiculoController@index
  POST       veiculos ....................................... veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .................................. veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .............................. veiculos.show › VeiculoController@show

                                                             Showing [5] routes
```

`php artisan route:list --except-vendor -v`
```text
  GET|HEAD   / .............................................. inicio › routes/web.php:7
             ⇂ web
  ANY        inicio ......................................... atalho › Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   manutencao ..................................... manutencao › routes/web.php:31
             ⇂ web
  GET|HEAD   simular/{quantidade} ........................... simular › routes/web.php:21
             ⇂ web
  GET|HEAD   sobre .......................................... sobre › routes/web.php:11
             ⇂ web
  GET|HEAD   status ......................................... status › routes/web.php:14
             ⇂ web
  GET|HEAD   veiculos ....................................... veiculos.index › VeiculoController@index
             ⇂ web
  POST       veiculos ....................................... veiculos.store › VeiculoController@store
             ⇂ web
  GET|HEAD   veiculos/json .................................. veiculos.json › VeiculoController@json
             ⇂ web
  GET|HEAD   veiculos/novo .................................. veiculos.create › VeiculoController@create
             ⇂ web
  GET|HEAD   veiculos/{indice} .............................. veiculos.show › VeiculoController@show
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} .......................... routes/web.php:42
             ⇂ web

                                                             Showing [12] routes
```

b) **Qual a diferença entre `--name` e `--path`? Dê um exemplo da sua saída em que os dois filtros dão resultados diferentes (ou explique por que deram o mesmo).**  
O filtro `--name` busca pelo **nome da rota** (definido com `->name(...)`), enquanto `--path` busca pelo **endereço da URL**. No meu projeto, `--name=veiculos` e `--path=veiculos` deram as mesmas 5 rotas porque todas as rotas de veículos usam `veiculos` tanto na URL (`/veiculos...`) quanto no nome (`veiculos.*`). Já na rota de redirecionamento `/inicio`, o endereço é `inicio`, mas o nome é `atalho`: `--name=atalho` encontra essa rota, enquanto `--path=atalho` não encontra nenhuma.

c) **No `-v`, qual middleware aparece nas suas rotas? Que três coisas que você já usou dependem dele? (Pista: sábado, R08.)**  
Aparece o grupo de middlewares **`web`**. Dele dependem:
1. **Sessão** (usada para salvar os veículos cadastrados com `session()->push('veiculos', ...)` e mensagens flash `->with('sucesso', ...)`).
2. **Cookies** (o cookie `laravel-session` identifica a sessão do navegador).
3. **Proteção CSRF** (valida o token `@csrf` nos envios `POST`).

---

## Tarefa 03: `Route::view` e redirecionamento permanente

a) **`curl -I` de `/catalogo` e de `/inicio` (o 302 do sábado): primeira linha e `Location`. Qual a diferença entre os dois códigos? Por que `/catalogo` merece um 301?**

`/catalogo`:
```text
HTTP/1.1 301 Moved Permanently
Location: /veiculos
```

`/inicio`:
```text
HTTP/1.1 302 Found
Location: /
```

O código **302** indica um redirecionamento temporário (um atalho conveniente para `/` sem substituir o endereço antigo definitivamente). Já o **301** indica que o endereço mudou de forma permanente; navegadores e buscadores guardam essa mudança e passam a apontar diretamente para `/veiculos`. Como `/catalogo` é um endereço antigo substituído em definitivo pela lista de veículos, o 301 é o mais adequado.

b) **`curl -i` de `/manutencao`: primeira linha e `Content-Type`. O que mudou em relação ao sábado?**
```text
HTTP/1.1 503 Service Unavailable
Content-Type: text/html; charset=utf-8
```
No sábado, `/manutencao` usava uma closure que devolvia texto puro (`Content-Type: text/plain; charset=UTF-8`). Agora, usando `Route::view('/manutencao', 'manutencao', [], 503)`, o Laravel entrega uma página HTML completa usando o layout e o menu do sistema (`Content-Type: text/html; charset=utf-8`), mantendo o status `503`.

c) **Quando usar `Route::view` e quando é preciso um controller?**  
`Route::view` deve ser usado em páginas fixas ou que recebem apenas dados estáticos simples (como `/sobre` ou `/manutencao`). Quando a página precisa buscar dados na sessão ou no banco, validar entradas, fazer cálculos ou decidir qual resposta devolver, é necessário usar um controller.

---

## Tarefa 04: uma rota, vários verbos

a) **No navegador: o envio vazio e um envio certo no `/contato`. Pelo terminal: `curl -i -X DELETE` e `curl -i -X POST` no `/contato` (primeira linha de cada).**
- **Envio vazio:** o formulário retornou com a mensagem de validação `Preencha a mensagem.` exibida em `<small class="erro">`.
- **Envio certo (mensagem com 10 ou mais caracteres):** redirecionou de volta para `/contato` exibindo a mensagem de sucesso `Mensagem recebida!`.
- **`curl -i -X DELETE http://127.0.0.1:8000/contato`:** `HTTP/1.1 405 Method Not Allowed`
- **`curl -i -X POST http://127.0.0.1:8000/contato`:** `HTTP/1.1 419 unknown status`

b) **`curl -i "http://127.0.0.1:8000/eco?x=1"` e `curl -i -X PUT http://127.0.0.1:8000/eco`. Se o `any` aceita todos os verbos, por que o `PUT` não chegou à closure?**
- **`GET /eco?x=1`:** `HTTP/1.1 200 OK` com corpo `{"verbo":"GET","dados":{"x":"1"}}`.
- **`PUT /eco`:** `HTTP/1.1 419 unknown status`.
O `PUT` não chegou à closure porque todas as rotas em `routes/web.php` passam pelo middleware `web`, que exige o token CSRF em requisições que alteram estado (`POST`, `PUT`, `PATCH`, `DELETE`). Como o `curl` não enviou token CSRF nem cookie de sessão, a proteção CSRF barrou a requisição antes de ela chegar à rota.

c) **Por que o `DELETE` no `/contato` deu um código e o `POST` pelo `curl` deu outro?**  
No `DELETE`, o roteador do Laravel verificou que `/contato` só aceita `GET` e `POST` (por causa do `Route::match(['get', 'post'], ...)`), então devolveu **405 (Method Not Allowed)** antes mesmo da verificação de CSRF. Já no `POST`, o verbo é aceito pela rota, então a requisição avançou para o middleware `web`, onde foi barrada pela ausência do token CSRF, gerando **419**.

---

## Tarefa 05: parâmetros para o controller

a) **O resultado de `/veiculos/0/simular`, `/veiculos/0/simular/2.5`, `/veiculos/0/simular/2.5?formato=json` e `/veiculos/99/simular/2`:**
- `/veiculos/0/simular` → `HTTP/1.1 200 OK`, exibe a view `veiculos.simular` com `Uno (Carro · ABC1D23)`, `Horas: 1` e `Total: R$ 5,00`.
- `/veiculos/0/simular/2.5` → `HTTP/1.1 200 OK`, exibe `Uno (Carro · ABC1D23)`, `Horas: 2.5` e `Total: R$ 12,50`.
- `/veiculos/0/simular/2.5?formato=json` → `HTTP/1.1 200 OK`, devolve JSON `{"veiculo":"Uno","placa":"ABC1D23","quantidade":2.5,"total":12.5}`.
- `/veiculos/99/simular/2` → `HTTP/1.1 404 Not Found` (posição 99 não existe na lista, dispara `abort(404)`).

b) **Explique como cada pedaço da URL chegou a cada parâmetro do método. O `Request` é o primeiro parâmetro e não está na URL: de onde ele vem?**  
Na rota `/veiculos/{indice}/simular/{quantidade?}`, o `{indice}` (ex.: `0`) é validado por `whereNumber('indice')` e entregue pelo Laravel ao parâmetro `int $indice`, e o `{quantidade?}` (ex.: `2.5`) é validado pela expressão regular `[0-9]+(\.[0-9]+)?` e entregue a `float $quantidade` (ou assume `1` quando omitido). Já o `Request $request` não vem da URL: o container de serviços (injeção de dependência) do Laravel cria e injeta automaticamente o objeto da requisição HTTP atual, permitindo ler a query string via `$request->query('formato')`.

c) **Tire o `= 1` do método e acesse `/veiculos/0/simular`. Copie o erro, explique e devolva o valor padrão.**  
Erro obtido (`HTTP 500`):
```text
ArgumentCountError: Too few arguments to function App\Http\Controllers\VeiculoController::simular(), 2 passed in .../ControllerDispatcher.php on line 46 and exactly 3 expected
```
Como `{quantidade?}` é opcional na rota, ao acessar `/veiculos/0/simular` a rota casa normalmente, mas o Laravel só passa 2 argumentos (`$request` e `$indice`). Sem o valor padrão `= 1` no método `simular()`, o PHP exige 3 argumentos e lança `ArgumentCountError`. Após o teste, o `= 1` foi devolvido.

---

## Tarefa 06: agrupando as rotas

a) **A saída do `git diff --no-index`. Quais linhas mudaram e por quê? (Se o grupo dos veículos estiver certo, as rotas dele não mudam.)**
```diff
diff --git a/rotas-t05.txt b/rotas-t06.txt
index 5df4ced..d3e3ef0 100644
--- a/rotas-t05.txt
+++ b/rotas-t06.txt
@@ -1,19 +1,19 @@
 
-  GET|HEAD   / .......................................................... inicio › routes/web.php:7
+  GET|HEAD   / .......................................................... inicio › PaginaController@inicio
   ANY        catalogo ................................................. Illuminate\Routing › RedirectController
-  GET|POST|HEAD contato ............................................... contato › routes/web.php:28
-  ANY        eco ...................................................... routes/web.php:43
+  GET|POST|HEAD contato ............................................... contato › PaginaController@contato
+  ANY        eco ...................................................... routes/web.php:30
   ANY        inicio ................................................... atalho › Illuminate\Routing › RedirectController
   GET|HEAD   manutencao ............................................... manutencao
   GET|HEAD   sobre .................................................... sobre
-  GET|HEAD   status ................................................... status › routes/web.php:17
+  GET|HEAD   status ................................................... status › routes/web.php:19
   GET|HEAD   veiculos ................................................. veiculos.index › VeiculoController@index
   POST       veiculos ................................................. veiculos.store › VeiculoController@store
   GET|HEAD   veiculos/json ............................................ veiculos.json › VeiculoController@json
   GET|HEAD   veiculos/novo ............................................ veiculos.create › VeiculoController@create
   GET|HEAD   veiculos/{indice} ........................................ veiculos.show › VeiculoController@show
   GET|HEAD   veiculos/{indice}/simular/{quantidade?} .................. veiculos.simular › VeiculoController@simular
-  GET|HEAD   {fallbackPlaceholder} .................................... routes/web.php:58
+  GET|HEAD   {fallbackPlaceholder} .................................... routes/web.php:48
```
Mudaram apenas:
- `/` e `/contato`, que deixaram de ser closures em `routes/web.php` e passaram a apontar para `PaginaController@inicio` e `PaginaController@contato`.
- Os números de linha das closures restantes (`/eco`, `/status` e fallback), porque o arquivo `routes/web.php` diminuiu.
As 6 rotas de `veiculos.*` permaneceram idênticas, provando que o grupo manteve os mesmos endereços, verbos, nomes e ações.

b) **O que deixou de se repetir no `web.php`? Quantas linhas ele tinha antes e quantas tem agora?**  
Deixaram de se repetir o controller (`[VeiculoController::class, ...]`), o prefixo de URL (`/veiculos`) e o prefixo de nome (`veiculos.`), além da lógica das closures de `/` e `/contato` que foram movidas para o `PaginaController`. O `routes/web.php` tinha **58 linhas** antes e passou a ter **48 linhas** agora.

---

## Tarefa 07: uma área administrativa

a) **A saída de `php artisan route:list --path=admin`:**
```text
  GET|HEAD   admin .......................................... admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda .................................... admin.ajuda
  POST       admin/limpar ................................... admin.limpar › AdminController@limpar

                                                             Showing [3] routes
```

b) **Cadastre dois itens, abra o painel, limpe e abra a lista de novo. O que aconteceu em cada passo?**
1. **Cadastro de dois veículos (`Onix` carro e `Pop` moto):** ambos foram gravados na chave `'veiculos'` da sessão.
2. **Abrir `/admin` (painel):** exibiu `Veículos cadastrados na sessão: 2`, com `Carros: 1` e `Motos: 1`.
3. **Clicar em “Limpar cadastros” (`POST /admin/limpar`):** o método `limpar()` executou `session()->forget('veiculos')`, redirecionou de volta para `/admin` e exibiu a mensagem `Cadastros apagados.` com total `0`.
4. **Abrir `/veiculos` (lista):** os veículos cadastrados na sessão sumiram da lista, restando apenas os 3 veículos fixos iniciais (`Uno`, `Biz` e `Gol`).

c) **Tire o ponto de `name('admin.')` e rode o `route:list` de novo. O que mudou? O que quebrou no menu? Devolva o ponto.**  
Sem o ponto (`->name('admin')`), o Laravel concatenou o prefixo diretamente com o nome de cada rota, gerando `adminpainel`, `adminajuda` e `adminlimpar` no `route:list`. Como o menu (`partials/menu.blade.php`) chama `route('admin.painel')`, todas as páginas passaram a quebrar com `Route [admin.painel] not defined.`. Após o teste, o ponto em `name('admin.')` foi devolvido.

---

## Tarefa 08: do grupo ao resource

a) **`php artisan route:list --name=veiculos`. Sem o `->parameters`, qual seria o nome do parâmetro? Teste e diga.**
```text
  GET|HEAD   veiculos ....................................... veiculos.index › VeiculoController@index
  POST       veiculos ....................................... veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/create ................................ veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/json .................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/{indice} .............................. veiculos.show › VeiculoController@show
  GET|HEAD   veiculos/{indice}/simular/{quantidade?} ........ veiculos.simular › VeiculoController@simular

                                                             Showing [6] routes
```
Sem o `->parameters(['veiculos' => 'indice'])`, o Laravel usa o singular do nome do recurso e gera **`{veiculo}`** (`veiculos/{veiculo}`).

b) **O link “Cadastrar” do menu continuou funcionando, mesmo com o endereço novo. Por quê? E o `curl -I` de `/veiculos/novo`?**  
O menu usa `route('veiculos.create')` (nome da rota), e não o endereço fixo `/veiculos/novo`. Como o nome `veiculos.create` foi mantido pelo `Route::resource`, o Laravel passou a gerar `/veiculos/create` automaticamente.  
Já no `curl -I http://127.0.0.1:8000/veiculos/novo`, a resposta é:
```text
HTTP/1.1 301 Moved Permanently
Location: /veiculos/create
```

c) **O que apareceu em `/veiculos/abc` antes e depois do `Route::pattern`? Por que o problema apareceu agora, e não no sábado?**  
- **Antes do `Route::pattern`:** `HTTP 500` com `TypeError: App\Http\Controllers\VeiculoController::show(): Argument #1 ($indice) must be of type int, string given`.
- **Depois do `Route::pattern('indice', '[0-9]+')`:** `HTTP 404 Not Found` (atendido pela rota `fallback`).
O problema apareceu agora porque o `Route::resource` cria `veiculos/{indice}` sem restrição de número, então `"abc"` casava com `{indice}` e chegava ao método `show(int $indice)`. No sábado (e até a Tarefa 07), a rota tinha `->whereNumber('indice')`, que barrava `"abc"` antes de chamar o controller.

d) **Antes do `Route::pattern`, por que o redirecionamento de `/veiculos/novo` precisava ficar acima do resource? E depois do `Route::pattern`, ainda precisa? Teste mudando a linha de lugar.**  
Antes do `Route::pattern`, a rota `veiculos/{indice}` aceitava qualquer texto. Se `Route::permanentRedirect('/veiculos/novo', ...)` ficasse abaixo do `resource`, a URL `/veiculos/novo` casaria primeiro com `veiculos/{indice}` (com `$indice = 'novo'`), gerando `TypeError` no `show(int $indice)`.  
Depois do `Route::pattern('indice', '[0-9]+')`, `{indice}` só aceita dígitos, então `'novo'` não casa com `veiculos/{indice}` e o redirecionamento funciona mesmo abaixo do `resource` (embora mantê-lo acima continue sendo uma boa prática).

---

## Tarefa 09: um segundo resource, só de leitura

a) **`php artisan route:list --name=vagas`:**
```text
  GET|HEAD   vagas .......................................... vagas.index › VagaController@index
  GET|HEAD   vagas/{vaga} ................................... vagas.show › VagaController@show

                                                             Showing [2] routes
```

b) **Aqui você usou `except`; na Tarefa 08, `only`. Reescreva cada um com o outro método. Quando cada um fica mais curto?**
- `vagas` com `only`:
```php
Route::resource('vagas', VagaController::class)->only(['index', 'show']);
```
- `veiculos` com `except`:
```php
Route::resource('veiculos', VeiculoController::class)
    ->except(['edit', 'update', 'destroy'])
    ->parameters(['veiculos' => 'indice']);
```
O `->only([...])` fica mais curto quando queremos **poucas rotas** das 7 (como em `vagas`, com apenas 2 de 7). O `->except([...])` fica mais curto quando queremos a **maioria das rotas** e só precisamos excluir 1, 2 ou 3 delas (como em `veiculos`, com 4 de 7).

c) **Acesse `/vagas/create`: qual rota atendeu? (Veja o `route:list`.) Na Aula 05 (A10), o resource tinha as 7 rotas. Por que não deixar as 7 aqui, com os métodos vazios?**  
Quem atendeu `/vagas/create` foi a rota **`vagas.show` (`vagas/{vaga}`)**, recebendo `$vaga = 'create'`. Como `'create'` não existe no array de vagas, o `show()` disparou `abort(404)`.  
Não devemos deixar as 7 rotas com métodos vazios porque rotas como `/vagas/create` ou `/vagas/1/edit` passariam a existir no `route:list` e devolveriam respostas em branco (status 200) ou erros inesperados, enganando quem consome o sistema; com `only`/`except`, só existem as rotas realmente implementadas.
