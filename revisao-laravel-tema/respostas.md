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
