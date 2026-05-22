<?php

namespace App\Services;

class MainOperations
{
    public static function generateHash(): string {
        //Gerar uma hash de 32 caracteres aleatórios - letras e algarismos:
        return bin2hex(random_bytes(16));
    }
}