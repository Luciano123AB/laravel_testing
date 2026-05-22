<?php

namespace App\Services;

class MainOperations
{
    public static function generateHash($numchars = 32): string {
        //Gerar uma hash de 32 caracteres aleatórios - letras e algarismos:
        // return bin2hex(random_bytes((int) $numchars / 2));

        //Nova implementação:
        return bin2hex(random_bytes($numchars));
    }
}