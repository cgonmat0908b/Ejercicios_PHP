<?php
/**
 * Distancia Hamming entre dos cadenas de igual longitud.
 * Devuelve -1 si las longitudes son distintas.
 */
function distanciaHamming(string $stringA, string $stringB, bool $caseSensitive = true): int
{
    if (mb_strlen($stringA) !== mb_strlen($stringB)) {
        return -1;
    }

    if (!$caseSensitive) {
        $stringA = mb_strtolower($stringA);
        $stringB = mb_strtolower($stringB);
    }

    // mb_str_split trata bien las tildes y la ñ
    $a = mb_str_split($stringA);
    $b = mb_str_split($stringB);
    $distancia = 0;

    foreach ($a as $i => $caracter) {
        if ($caracter !== $b[$i]) {
            $distancia++;
        }
    }

    return $distancia;
}
