<?php

declare(strict_types=1);

namespace App\Domain\Estacionamento;

use InvalidArgumentException;

abstract class Veiculo
{
    private string $placa;
    private string $modelo;

    public function __construct(string $placa, string $modelo)
    {
        $placa = strtoupper(trim($placa));
        $modelo = trim($modelo);

        if (!preg_match('/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/D', $placa)) {
            throw new InvalidArgumentException('Informe a placa no formato ABC1234 ou ABC1D23.');
        }
        if ($modelo === '') {
            throw new InvalidArgumentException('O modelo deve ser informado.');
        }

        $this->placa = $placa;
        $this->modelo = $modelo;
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    abstract public function tipo(): string;

    abstract public function calcularTarifaHora(): float;

    public function calcularValor(int $horas): float
    {
        if ($horas < 1) {
            throw new InvalidArgumentException('A duração deve ser de pelo menos uma hora.');
        }

        return $horas * $this->calcularTarifaHora();
    }

    public function paraArray(): array
    {
        return [
            'tipo' => $this->tipo(),
            'placa' => $this->placa,
            'modelo' => $this->modelo,
            'tarifaHora' => $this->calcularTarifaHora(),
        ];
    }
}
