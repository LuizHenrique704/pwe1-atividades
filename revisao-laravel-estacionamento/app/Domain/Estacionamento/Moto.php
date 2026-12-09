<?php

declare(strict_types=1);

namespace App\Domain\Estacionamento;

class Moto extends Veiculo
{
    public function tipo(): string
    {
        return 'moto';
    }

    public function calcularTarifaHora(): float
    {
        return 3.0;
    }
}
