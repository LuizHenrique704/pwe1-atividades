# Diário do LLM (R09)

**Aluno:** Luiz Henrique de Sousa Vieira  
**Tema:** Estacionamento do Campus  
**LLM usado:** ChatGPT

## Interação 1 — R04, página inicial

**Prompt exato:** `vamos ao r04`

**Resposta e resultado:** O ChatGPT orientou a criar as views com o Artisan e a montar a página inicial com Blade. Ao abrir a raiz do sistema, vi “Estacionamento do Campus”, o tema, o link Início e meu nome no rodapé.  
**Classificação:** A — funcionou de primeira.  
**Aprendizado:** O conteúdo principal está em `inicio.blade.php`. O layout organiza a página e inclui o arquivo do menu.

## Interação 2 — R05, link da lista

**Prompt exato:** `so tem isso na tela, não aparece veiculos` (enviei uma captura da página).

**Resposta e resultado:** A orientação foi abrir `/veiculos` diretamente e, se a lista abrisse, conferir a view do menu, reaplicá-la e limpar o cache das views. O endereço abriu e o link Veículos apareceu no menu.  
**Classificação:** A — a orientação de diagnóstico funcionou.  
**Aprendizado:** Testar o endereço diretamente ajuda a descobrir se o problema está na rota ou no link exibido na página.

## Interação 3 — R05, polimorfismo e controller

**Prompt exato:** `quais as respostas do r5`

**Resposta e resultado:** O ChatGPT explicou por que a lista mostra preços diferentes para duas horas e descreveu o caminho da requisição até a view. A explicação corresponde ao código: o controller fornece os objetos e cada veículo usa a tarifa da sua classe.  
**Classificação:** A — a explicação corresponde à implementação.  
**Aprendizado:** A view chama `calcularValor(2)` do mesmo jeito em todos os veículos. Dentro desse método, o Uno usa a tarifa de Carro e a Biz usa a de Moto.

## Interação 4 — R07, primeiro teste da rota JSON

**Prompt exato:** `ok` (resposta à orientação anterior, que deu sequência ao R07).

**Resposta e resultado:** O ChatGPT orientou a aplicar o controller e as rotas e a testar `/veiculos/json` com curl. No primeiro teste, recebi `HTTP/1.1 404 Not Found` e a página HTML de endereço desconhecido. Precisei de uma orientação adicional para conferir o registro da rota e testar novamente. Depois confirmei que funcionou.  
**Classificação:** B — o procedimento precisou de ajuste no meu ambiente.  
**Aprendizado:** O título da página de erro mostrou que a requisição chegou ao estacionamento. Ainda era preciso verificar se a rota específica do JSON estava sendo atendida.

## Interação 5 — R07, interpretação do JSON

**Prompt exato:** `oq responder no R07`

**Resposta e resultado:** O ChatGPT explicou como registrar o resultado do curl e por que a conversão padrão dos objetos não expõe os atributos privados. No código, `paraArray()` escolhe os campos tipo, placa, modelo e tarifa por hora.  
**Classificação:** A — aproveitei a explicação para interpretar o código.  
**Aprendizado:** O cabeçalho Content-Type identifica o formato da resposta. Já os campos que chegam no corpo dependem dos dados que o controller entrega a `response()->json()`.

## Interação 6 — R02, testes de Veiculo e Carro

**Prompt exato:** `Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado.`

**Resposta e resultado:** O ChatGPT sugeriu testar a limpeza de espaços, a placa antiga, o formato inválido, o modelo em branco e a duração zero. Executei as cinco entradas no Tinker. Os valores e as mensagens de exceção coincidiram com as previsões.  
**Classificação:** A — as cinco previsões foram confirmadas.  
**Aprendizado:** O construtor aceita uma placa válida com espaços ao redor e a guarda em maiúsculas. Já um modelo formado apenas por espaços fica vazio depois de `trim()` e é recusado.

## Tarefa obrigatória 1 — Casos de teste da regra

**Prompt usado:** “Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado.”

| Nº | Entrada no Tinker | Resultado esperado pelo LLM | Resultado real | Acertou? |
|---|---|---|---|---|
| 1 | `(new Carro(' abc1d23 ', ' Uno '))->paraArray();` | Tipo carro, placa ABC1D23, modelo Uno e tarifa 5.0 | `["tipo" => "carro", "placa" => "ABC1D23", "modelo" => "Uno", "tarifaHora" => 5.0]` | Sim |
| 2 | `(new Carro('ABC1234', 'Uno'))->calcularValor(3);` | 15.0 | 15.0 | Sim |
| 3 | `new Carro('1234567', 'Uno');` | InvalidArgumentException sobre o formato da placa | InvalidArgumentException — Informe a placa no formato ABC1234 ou ABC1D23. | Sim |
| 4 | `new Carro('ABC1D23', '   ');` | InvalidArgumentException sobre o modelo vazio | InvalidArgumentException — O modelo deve ser informado. | Sim |
| 5 | `(new Carro('ABC1D23', 'Uno'))->calcularValor(0);` | InvalidArgumentException sobre a duração mínima | InvalidArgumentException — A duração deve ser de pelo menos uma hora. | Sim |
| 6 (meu) | Ainda não executei meu caso próprio. | — | A registrar após o teste. | — |

### Saída do Tinker

Transcrição dos cinco casos distintos. O teste da placa inválida foi executado duas vezes e está registrado uma vez.

```text
> (new Carro(' abc1d23 ', ' Uno '))->paraArray();
= [
    "tipo" => "carro",
    "placa" => "ABC1D23",
    "modelo" => "Uno",
    "tarifaHora" => 5.0,
  ]

> (new Carro('ABC1234', 'Uno'))->calcularValor(3);
= 15.0

> new Carro('1234567', 'Uno');
   InvalidArgumentException  Informe a placa no formato ABC1234 ou ABC1D23.

> new Carro('ABC1D23', '   ');
   InvalidArgumentException  O modelo deve ser informado.

> (new Carro('ABC1D23', 'Uno'))->calcularValor(0);
   InvalidArgumentException  A duração deve ser de pelo menos uma hora.
```

## Tarefa obrigatória 2 — Verificação de uma explicação

**Pergunta feita ao LLM:** `quais as respostas do r5`  
**Conceito verificado:** como o controller passa a lista de veículos para a view.

**Explicação recebida:** Ao acessar `/veiculos`, a rota chama `VeiculoController@index`. O método reúne os objetos e envia a lista à view `veiculos.index`, que percorre os veículos para gerar o HTML.

**Trecho da documentação oficial:** “The second argument is an array of data that should be made available to the view.” [Laravel 13 — Views](https://laravel.com/docs/13.x/views#passing-data-to-views)

**Veredito:** Correta para o conceito verificado. Em `view('veiculos.index', ['veiculos' => $this->itens()])`, o primeiro argumento identifica a página e o segundo fornece os dados. A chave `veiculos` explica de onde vem a variável `$veiculos` usada no `@forelse`. O nome da rota, a classe e os valores das tarifas são detalhes do nosso projeto.

## Resumo das interações registradas

| Classificação | Quantidade |
|---|---|
| A — Funcionou de primeira | 5 |
| B — Funcionou com ajuste | 1 |
| C — Não funcionou | 0 |
| D — Inventou algo | 0 |
| **Total** | **6** |

## Conclusão

A IA me ajudou a relacionar os valores cobrados pelas horas com as classes Carro e Moto.  
Quando o link Veículos não apareceu, testar a rota pelo endereço ajudou a localizar o problema no menu.  
No R07, eu esperava JSON e recebi uma página HTML com erro 404. Precisei conferir a rota antes de registrar o resultado.  
No Tinker, consegui comparar cada previsão com o que o PHP realmente devolveu, inclusive as mensagens das exceções.
