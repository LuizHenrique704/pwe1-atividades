# Estacionamento do Campus — Revisão Laravel
Luiz Henrique de Sousa Vieira · Programação Web I · Tema 08 — Estacionamento

Evolução do projeto do sábado letivo (`sabado-letivo/`): reorganização de rotas, `Route::view`, redirecionamentos `301`/`302`, `Route::match`/`Route::any`, parâmetros no controller, grupos de rotas, área administrativa, `Route::resource` e cache de rotas.

**Versão instalada do Laravel:** Laravel Framework 13.44.1

## Classes do domínio

| Classe | Papel | Como calcula a tarifa |
|---|---|---|
| `Veiculo` | Mãe abstrata | Declara `calcularTarifaHora()`. O método `calcularValor()` multiplica as horas pela tarifa que a filha fornece. |
| `Carro` | Filha de `Veiculo` | Retorna R$ 5,00 por hora. |
| `Moto` | Filha de `Veiculo` | Retorna R$ 3,00 por hora. |

## Como rodar no Linux
Na pasta `revisao-laravel-tema`, com PHP, Composer e PDO SQLite instalados:

```bash
composer install
cp -n .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

## Rotas finais (Tarefa 10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| (a preencher na Tarefa 10) | | | |
