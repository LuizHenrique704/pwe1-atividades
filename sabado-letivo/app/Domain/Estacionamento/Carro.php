<?php

declare(strict_types=1);

namespace App\Domain\Estacionamento;

class Carro extends Veiculo
{
    public function tipo(): string
    {
        return 'carro';
    }

    public function calcularTarifaHora(): float
    {
        return 5.0;
    }
}
