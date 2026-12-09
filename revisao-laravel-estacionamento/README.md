# Revisão Laravel — Estacionamento do Campus (Tema 08)

- **Aluno:** Luiz Henrique de Sousa Vieira
- **Disciplina:** Programação Web I — IFCE Campus Boa Viagem
- **Ponto de partida:** `sabado-letivo`

## Mapa final de rotas

| Verbo | URI | Nome | Ação |
|---|---|---|---|
| GET / HEAD | / | inicio | PaginaController@inicio |
| GET / HEAD | /admin | admin.painel | AdminController@painel |
| GET / HEAD | /admin/ajuda | admin.ajuda | view admin.ajuda |
| POST | /admin/limpar | admin.limpar | AdminController@limpar |
| GET / POST / HEAD | /contato | contato | PaginaController@contato |
| ANY | /eco | — | Closure |
| ANY | /frota | — | Redireciona para /veiculos (301) |
| ANY | /inicio | atalho | Redireciona para / (302) |
| GET / HEAD | /manutencao | manutencao | view manutencao (503) |
| GET / HEAD | /sobre | sobre | view sobre |
| GET / HEAD | /status | status | Closure |
| GET / HEAD | /vagas | vagas.index | VagaController@index |
| GET / HEAD | /vagas/{vaga} | vagas.show | VagaController@show |
| GET / HEAD | /veiculos | veiculos.index | VeiculoController@index |
| POST | /veiculos | veiculos.store | VeiculoController@store |
| GET / HEAD | /veiculos/create | veiculos.create | VeiculoController@create |
| GET / HEAD | /veiculos/json | veiculos.json | VeiculoController@json |
| ANY | /veiculos/novo | — | Redireciona para /veiculos/create (301) |
| GET / HEAD | /veiculos/{indice} | veiculos.show | VeiculoController@show |
| GET / HEAD | /veiculos/{indice}/simular/{quantidade?} | veiculos.simular | VeiculoController@simular |
| GET / HEAD | /{fallbackPlaceholder} | — | Closure de página 404 |

O padrão global de `indice` aceita dígitos. O parâmetro `vaga` recebe texto e o controller verifica se a posição existe. A rota de fallback é registrada por último.
