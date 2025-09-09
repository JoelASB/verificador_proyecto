<?php
/**
 * FUNCIONES 
 * 
 * Proporciona funciones para analizar un texto y determinar:
 *  - Si es un palíndromo
 *  - Si son anagramas
 *  - Si no cumplen
 *  - Si hay error en la entrada
 */

/**
 * Analiza un texto y retorna información
 *
 * @param string $texto
 * @return array
 */
function analizar_texto($texto) {
    $texto = trim($texto);

    // Validación inicial
    if ($texto === "" || ctype_space($texto)) {
        return [
            'tipo' => 'error',
            'mensaje' => 'Escribe algo para analizar'
        ];
    }

    // Normalizar espacios múltiples
    $texto = preg_replace('/\s+/', ' ', $texto);

    $palabras = explode(' ', $texto);

    if (count($palabras) === 1) {
        return analizar_palindromo($palabras[0]);
    } elseif (count($palabras) === 2) {
        return analizar_anagrama($palabras[0], $palabras[1]);
    } else {
        return [
            'tipo' => 'error',
            'mensaje' => 'Escribe máximo dos palabras para analizar'
        ];
    }
}

/**
 * Detecta si una palabra es palíndromo
 */
function analizar_palindromo($palabra) {
    $limpia = limpiar_texto($palabra);
    $reversa = strrev($limpia);

    if ($limpia === $reversa) {
        return [
            'tipo' => 'palindromo',
            'mensaje' => '"' . $palabra . '" ES un palíndromo',
            'detalle' => 'Se lee igual al derecho y al revés',
            'debug' => [
                'original' => $limpia,
                'reversa' => $reversa,
                'explicacion' => 'Comparación de palabra con su reverso'
            ]
        ];
    } else {
        return [
            'tipo' => 'no-palindromo',
            'mensaje' => '"' . $palabra . '" NO es un palíndromo',
            'detalle' => 'No se lee igual al derecho y al revés',
            'debug' => [
                'original' => $limpia,
                'reversa' => $reversa,
                'explicacion' => 'Comparación de palabra con su reverso'
            ]
        ];
    }
}

/**
 * Detecta si dos palabras son anagramas
 */
function analizar_anagrama($palabra1, $palabra2) {
    $limpia1 = limpiar_texto($palabra1);
    $limpia2 = limpiar_texto($palabra2);

    $ordenada1 = str_split($limpia1);
    $ordenada2 = str_split($limpia2);

    sort($ordenada1);
    sort($ordenada2);

    if ($ordenada1 === $ordenada2) {
        return [
            'tipo' => 'anagrama',
            'mensaje' => '"' . $palabra1 . '" y "' . $palabra2 . '" SON anagramas',
            'detalle' => 'Tienen las mismas letras en diferente orden',
            'debug' => [
                'palabra1' => $limpia1,
                'palabra2' => $limpia2,
                'ordenada1' => implode('', $ordenada1),
                'ordenada2' => implode('', $ordenada2),
                'explicacion' => 'Comparación de letras ordenadas'
            ]
        ];
    } else {
        return [
            'tipo' => 'no-anagrama',
            'mensaje' => '"' . $palabra1 . '" y "' . $palabra2 . '" NO son anagramas',
            'detalle' => 'No tienen las mismas letras en diferente orden',
            'debug' => [
                'palabra1' => $limpia1,
                'palabra2' => $limpia2,
                'ordenada1' => implode('', $ordenada1),
                'ordenada2' => implode('', $ordenada2),
                'explicacion' => 'Comparación de letras ordenadas'
            ]
        ];
    }
}

/**
 * Limpia un texto para análisis
 */
function limpiar_texto($texto) {
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]/u', '', $texto);
    return $texto;
}
?>
