<?php

namespace App\Enums;

enum MovementType: string
{
    case Entrada = 'entrada';
    case Salida  = 'salida';
    case Merma   = 'merma';

    public function sign(): int
    {
        return $this === self::Entrada ? 1 : -1;
    }
}