# Respostas: sábado letivo (28/11/2026)

Nome: Luiz Henrique de Sousa Vieira
Tema: 08 — Estacionamento

## R02: Classes do domínio

### Saída do tinker
```
❯ php artisan tinker
Psy Shell v0.12.24 (PHP 8.5.13 — cli) by Justin Hileman
New PHP manual is available (latest: 3.1.4). Update with `doc --update-manual`
> $carro = new \App\Domain\Estacionamento\Carro('ABC1D23', 'Uno');

= App\Domain\Estacionamento\Carro {#7467}

> $moto = new \App\Domain\Estacionamento\Moto('XYZ4E56', 'Biz');

= App\Domain\Estacionamento\Moto {#7480}

> $carro->calcularValor(3);

= 15.0

> $moto->calcularValor(3);

= 9.0

> $moto->paraArray();

= [
    "tipo" => "moto",
    "placa" => "XYZ4E56",
    "modelo" => "Biz",
    "tarifaHora" => 3.0,
  ]

> new \App\Domain\Estacionamento\Carro('1234567', 'Uno');

   InvalidArgumentException  Informe a placa no formato ABC1234 ou ABC1D23.

> 
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: _sim_
c) _O Composer usa o padrão PSR-4 para encontrar as classes. Neste projeto, o prefixo App\ corresponde à pasta app/. Por isso, ao criar App\Domain\Estacionamento\Carro, o Laravel consegue carregar app/Domain/Estacionamento/Carro.php. No Linux, as maiúsculas e minúsculas do caminho precisam coincidir._

## R03: Rotas rápidas

### Saídas
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 13:34:46 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6IlcyTThFdG1ORWJZZVlnMi9LbE9uT1E9PSIsInZhbHVlIjoiZ0VQYnh6d3FTQzRwUTA0VnNjYjkxcHpMRUxQQlFqeExlVi9XMjVJc1l4ZlplRDJuU25rejRIeEoydnpHSFdPRVQybzJrWWlKb0hpMTUrVjlqeTQxeHZzelFOcFNUWHNLNkx1d0lSUE5qSEdNSDQ5RjlWb2lnNkJmeDRoQjhhUE8iLCJtYWMiOiI4MWE1M2FkNWVlZjFkMjI0ZDE0NjJkMDk1NzhiZDllYWVmNmVhNDhlMmM5MGFlODgzOTUxMzEzZmYwMTJjZDBjIiwidGFnIjoiIn0%3D; expires=Sun, 29 Nov 2026 15:34:46 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImczY3AycGZ1azByZm1CZ1pwLzZVK2c9PSIsInZhbHVlIjoibm5oMjJ3S05LQUo0ZnpHMW56THVPeGVwbkhXdkJZQm5rYmFzb3JsTlZIeXo0MHVFNE5pS1gzRTdQZUdiUGMzOVhnVWlzU0R2Q2NaSlg5S3F6cXgwZi9vUWZTM3AzNWVkaVJIL09pQ1JFeGZOLy9uaXY5OUVTdHZKZVNaLy9ieXYiLCJtYWMiOiI0Yzc0NDRmNjZiNTUzM2FhMTg2NjllMmU2YjkyNDU1NWJhMDM0YzRlMDg4OTkyMWJiYzg1Y2Q0NGJmMjNlMDM2IiwidGFnIjoiIn0%3D; expires=Sun, 29 Nov 2026 15:34:46 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"sistema":"Estacionamento do Campus","tema":"08 \u2014 Estacionamento","autor":"Luiz Henrique de Sousa Vieira","versao":"1.0"}HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 13:34:46 GMT
Content-Type: text/plain; charset=UTF-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjR6Q2V4K1J5ZExLaDh3WXJldktlaXc9PSIsInZhbHVlIjoibkxMcDlGZjRJM1RGd2s4c2FldHJuczlHYW8yUjhFNFE1MVVBMEhnalZZeUU4WXdYUVBZZVZDSUZjZ2dvY0FMeDUrZm80YklyWnl6WmltRUdQL1dCNkR1azV3ZDZCZjljU0VJeEQ2RDFDdnNpR2FRamtSbk45K0t4NUF3eTVSOVYiLCJtYWMiOiJlNTA4ZGFlZTYxYjNlMWM5ODE0M2VhOTg5ZTVlMDlkZTEwNDIxMmRjN2RjNWMwNDkyNTI1Y2JmMWM3NmExOTAyIiwidGFnIjoiIn0%3D; expires=Sun, 29 Nov 2026 15:34:46 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlBOS2ZmbWV5OGlGcnlxSnU5NUYzS0E9PSIsInZhbHVlIjoia3pjWXZsV2NaQTZlV3lPcHJMZXROSWhOWXpqOHR0VUluUkJCb0tveTZPc1puQU4wbVg0NE9qSnZ1ZUl0SGd1U1VwTXZmcVl0V0pxL0pEaVJzTWIwd0tiME01c2lhRC9zOFBHakptdkJoMGdtUEczVklDNFJMd0hWaW8vS2Z6NUkiLCJtYWMiOiI1OWE5MTVhNmY5NDk5ZTY4NWI4OWU5ZmMzYWQxMWI1NDEyNjkzYjVmMjhhYWQzNGY5OTgxMDNkMmM5MmZhZmFhIiwidGFnIjoiIn0%3D; expires=Sun, 29 Nov 2026 15:34:46 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Sistema em manutençãoHTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 13:34:46 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6InlPcHgvU1E4dzBkeGorOTc5dCtxQVE9PSIsInZhbHVlIjoiNlVicmxLcDlzblRWWDhsQm9ZRHZRUDFHWS8yUzRzMmRXaHh4VHpyN3lxOVpmN2k3bzNSNDFCR0F1UVNEMTBpSk5CQ1ljT1BQczZWT29lYm4yR2JrazROZ2k3OHFDMnJDQWJZd3RzdGk1QjVVZ3IwVzlsYS9PSDB0TU9ZcVlBTGoiLCJtYWMiOiI3YzBjNGZkYWIyMTA5NzdlODI0MWU5M2JiYWZhMWQ3MGViMTkxZDVmMjRlNDQ1NzI1YzVkZjZmMjZlNWQ4MzY0IiwidGFnIjoiIn0%3D; expires=Sun, 29 Nov 2026 15:34:46 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImdpVU0rbE5wTG1HMWhkQzVFTlg3aGc9PSIsInZhbHVlIjoiTkJhdWxwcHhYb3QrS0lrbGY2Nzl6REVTbUhXQ0o0R1VFdEtvdjZDOEoxTlMvK1FZWGx1NmQvSStsS2hHa1FSc1pvM1E4WnIyeEpuVCtEczBkZzlORmM3V2xwRFZIZ0RyQWdnRDF5Q0Zob1NUaVg3bi9vTDVzNWVVVUlTcE8zangiLCJtYWMiOiI3YWI4NDM4ZmQ0ZGZiZTI5NGM5YjE1M2E3MDNhMzI0MjQ3MTFiOTlhOTE5YWVkZjZmZjExNDJhNTAzODE1NDgyIiwidGFnIjoiIn0%3D; expires=Sun, 29 Nov 2026 15:34:46 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>HTTP 404
```

a) Em /status, o cabeçalho Content-Type: application/json indica que o corpo da resposta contém JSON. Em /inicio, recebi HTTP/1.1 302 Found e Location: /, que orienta o navegador a abrir a página inicial.

b) /simular/abc retornou 404. A rota usa whereNumber('quantidade'), então abc não corresponde ao formato aceito. O Laravel descarta essa rota antes de executar a função que calcula a tarifa.

c) Em /simular/3, a função da rota (closure) recebe a quantidade de horas, cria um Carro e chama calcularValor(3). A classe Carro faz parte do Model, pois contém a regra de tarifa. A própria função devolve o resultado em texto, sem precisar de uma view Blade.

## R04: Layout, menu e página inicial

a) Quais três arquivos o Blade juntou para montar a página inicial?
O inicio.blade.php fornece o título e o conteúdo da página. Com @extends('layouts.app'), ele usa a estrutura do layouts/app.blade.php. Dentro desse layout, @include('partials.menu') insere o menu de partials/menu.blade.php.

b) Por que o menu usa route('inicio')?
O link usa o nome definido em routes/web.php por ->name('inicio'). Se eu mudar o endereço da página e mantiver esse nome, o Laravel gera o novo endereço sem que eu precise editar o menu.
## R05: A lista pelo controller

a) Por que a mesma chamada gera valores diferentes?
Isso acontece por polimorfismo. A view chama $veiculo->calcularValor(2) para todos os veículos. Dentro desse método, $this->calcularTarifaHora() usa a tarifa da classe do objeto. Para o Uno e o Gol, que são objetos Carro, duas horas custam R$ 10,00. Para a Biz, que é um objeto Moto, duas horas custam R$ 6,00.

b) Qual é o caminho da requisição GET /veiculos e onde entram as classes do domínio?
Quando acesso /veiculos, a rota em routes/web.php chama o método index() de VeiculoController. Ele usa itens() para montar a lista de objetos Carro e Moto. É aí que entram as classes do domínio. O controller envia essa lista à view veiculos.index, que percorre os objetos com @forelse, consulta os dados e o valor de duas horas e gera o HTML exibido no navegador.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
GET /qualquer-coisa
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
```

a) a) Quem respondeu em cada caso?
Em /veiculos/99, a rota de detalhe reconhece o índice numérico e chama VeiculoController@show. Como a posição 99 não existe na lista, o controller dispara o erro 404 e o Laravel exibe sua página de erro. Em /qualquer-coisa, nenhuma rota específica corresponde ao endereço. A Route::fallback devolve a view nao-encontrada com status 404. Por isso as duas páginas podem ter aparências diferentes mesmo com o mesmo status.
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página não encontrada | Estacionamento do Campus</title>
    <style>
        body { font: 1rem/1.55 system-ui, sans-serif; max-width: 48rem; margin: 2rem auto; padding: 0 1rem; color: #172d30; }
        nav { display: flex; gap: 1rem; flex-wrap: wrap; padding-bottom: 1rem; border-bottom: 1px solid #b8c9c5; }
        a { color: #145e55; } label { display: block; } input, select, button { font: inherit; padding: .35rem; }
        .erro { color: #962d24; } footer { margin-top: 3rem; } li { margin-bottom: .5rem; }
    </style>
</head>
<body>
    <nav aria-label="Menu principal">
    <a href="http://127.0.0.1:8000">Início</a>
    <a href="http://127.0.0.1:8000/veiculos">Veículos</a>
</nav>
    <main>
        <h1>Página não encontrada</h1>
<p>Confira o endereço ou volte ao <a href="http://127.0.0.1:8000">início</a>.</p>
    </main>
    <footer>Luiz Henrique de Sousa Vieira</footer>
</body>
</html>
```

a) Saída colada acima.
b) Recebi [{},{},{}], um objeto vazio para cada veículo. Isso aconteceu porque os atributos das classes são privados e a conversão padrão para JSON só inclui propriedades públicas. Com paraArray(), cada veículo fornece um array com tipo, placa, modelo e tarifa por hora. Esses campos aparecem na resposta JSON.

## R08: Formulário de cadastro

a) Testes:
| Teste | Resultado observado |
|---|---|
| Formulário vazio | O formulário pediu o preenchimento dos campos obrigatórios. |
| Placa `abc` | Apareceu o aviso de que a placa deve ter sete caracteres. |
| Placa `0000000` | Apareceu o aviso para usar o formato `ABC1234` ou `ABC1D23`. |
| Moto `Pop`, placa `QWE1A23` | O cadastro foi aceito. A Pop apareceu na lista e continuou lá depois que atualizei a página. |

b) A placa passou pelo validate porque tem sete caracteres. Quem recusou o formato foi o construtor de Veiculo, que lançou uma InvalidArgumentException. O catch do controller capturou a exceção e usou withErrors() para associar a mensagem ao campo placa. No formulário, @error('placa') exibiu o aviso.

c)
```
HTTP/1.1 419 unknown status
O curl enviou o POST sem o token CSRF do formulário e sem o cookie da sessão. O Laravel recusou a requisição antes de executar o cadastro. O código 419 é o resultado esperado, mesmo aparecendo unknown status depois dele.
```

d) _Neste projeto, o Laravel usa JSON para gravar os dados da sessão. Por isso, guardo o array retornado por paraArray(), com tipo, placa, modelo e tarifa. Na próxima requisição, o controller lê o tipo e usa a placa e o modelo para reconstruir um Carro ou uma Moto._

e) Do clique em Cadastrar até a exibição da lista, ocorreram duas requisições. Na primeira, POST /veiculos, o Laravel conferiu o token CSRF, o controller validou os campos, criou a Moto e guardou seus dados na sessão. Em seguida, respondeu com um redirecionamento. Na segunda, GET /veiculos, o controller reconstruiu a moto a partir da sessão e a página exibiu a Pop junto com a mensagem de sucesso. Quando atualizei a página para conferir, fiz um GET adicional e a Pop continuou na lista.

## R10: Testes finais e explicações

### route:list
```
## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET/HEAD | `/` | `inicio` | Closure que exibe a página inicial |
| ANY | `/inicio` | `atalho` | `RedirectController` redireciona para `/` com status 302 |
| GET/HEAD | `/manutencao` | `manutencao` | Closure que responde “Sistema em manutenção” com status 503 |
| GET/HEAD | `/simular/{quantidade}` | `simular` | Closure que cria um `Carro` e calcula o valor pelas horas informadas |
| GET/HEAD | `/sobre` | `sobre` | Closure que devolve a descrição do sistema em texto |
| GET/HEAD | `/status` | `status` | Closure que devolve os dados do sistema em JSON |
| GET/HEAD | `/veiculos` | `veiculos.index` | `VeiculoController@index` lista os veículos |
| POST | `/veiculos` | `veiculos.store` | `VeiculoController@store` valida os dados e guarda o veículo na sessão |
| GET/HEAD | `/veiculos/json` | `veiculos.json` | `VeiculoController@json` devolve a lista em JSON |
| GET/HEAD | `/veiculos/novo` | `veiculos.create` | `VeiculoController@create` exibe o formulário |
| GET/HEAD | `/veiculos/{indice}` | `veiculos.show` | `VeiculoController@show` exibe o detalhe ou retorna 404 se o índice não existir |
| GET/HEAD | `/{fallbackPlaceholder}` | Sem nome | Closure de fallback que exibe a página personalizada com status 404 |
```

### Caminho de três requisições
Closure: GET /simular/2 → rota em routes/web.php → a função cria um Carro e chama calcularValor(2) → resposta em texto com R$ 10,00, status 200.
Controller e view: GET /veiculos/0 → rota veiculos.show → VeiculoController@show busca o primeiro veículo, o Uno → a view veiculos.show exibe os dados → HTML, status 200.
JSON: GET /veiculos/json → rota veiculos.json → VeiculoController@json chama paraArray() em cada veículo → response()->json() devolve a lista → JSON, status 200.

### Perguntas de revisão
1. GET consulta um recurso, como /veiculos. POST envia os dados do cadastro a /veiculos e altera a sessão.
2. Em uma chamada feita num arquivo com strict_types=1, passar a string '12' onde o parâmetro exige float provoca TypeError. O modo estrito para argumentos escalares é definido no arquivo que faz a chamada.
3. Atributos privados protegem o estado validado no construtor. A view consulta o modelo pelo método público getModelo().
4. {{ $x }} escapa caracteres especiais de HTML. {!! $x !!} insere HTML bruto. Para dados do formulário, usamos a primeira forma para que o texto digitado seja exibido como texto.
5. Model: classes em app/Domain/Estacionamento. View: arquivos Blade em resources/views. Controller: VeiculoController. Os veículos cadastrados pertencem à sessão. O driver da sessão pode usar SQLite sem que exista uma tabela de veículos.
6. A fallback é o destino quando nenhuma rota regular atende. Mantenho a declaração por último, como pede o exercício. Para verificar o comportamento de uma nova rota na versão instalada, confira verbo, restrições e o caminho registrado.
7. 200 indica sucesso na lista ou no JSON. 302 encaminha /inicio à raiz. 404 indica um índice ou endereço ausente. 419 indica aqui a falha de proteção CSRF no POST manual. 503 informa indisponibilidade em /manutencao.
