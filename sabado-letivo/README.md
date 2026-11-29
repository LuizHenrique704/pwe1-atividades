# Estacionamento do Campus
Luiz Henrique de Sousa Vieira · Programação Web I · Tema 08 — Estacionamento

O sistema cadastra carros e motos e calcula o custo do estacionamento pelo número de horas. Os exemplos usam as tarifas do trabalho anterior: R$ 5 por hora para carro e R$ 3 para moto. Cada navegador mantém seus próprios cadastros na sessão.

**Versão instalada do Laravel:** Laravel Framework 13.44.1

## Classes do domínio (R02)

| Classe | Papel | Como calcula a tarifa |
|---|---|---|
| Veiculo | Mãe abstrata | Declara `calcularTarifaHora()`. O método `calcularValor()` multiplica as horas pela tarifa que a filha fornece. |
| Carro | Filha de Veiculo | Retorna R$ 5,00 por hora. |
| Moto | Filha de Veiculo | Retorna R$ 3,00 por hora. |

## Como rodar no Linux
Na pasta do projeto Laravel, com PHP, Composer e PDO SQLite instalados:

```bash
composer install
cp -n .env.example .env
# Apenas em uma instalação nova, se APP_KEY ainda estiver vazia:
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Abra http://127.0.0.1:8000. No primeiro uso do pacote de retomada, siga antes o arquivo LEIA-PRIMEIRO.md que acompanha o ZIP.

