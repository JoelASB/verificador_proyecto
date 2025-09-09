<?php
/**
 * TESTS TDD COMPLETOS - VALIDADOR
 * Desarrollado siguiendo TDD: RED → GREEN → REFACTOR
 */

require_once 'funciones.php';

echo "TESTS TDD COMPLETOS - DETECTOR 2 EN 1\n";
echo "=====================================\n\n";

$tests_pasados = 0;
$tests_totales = 0;
$errores = [];

/**
 * Función para ejecutar tests
 */
function test($descripcion, $input, $tipo_esperado, $debe_funcionar = null) {
    global $tests_pasados, $tests_totales, $errores;
    
    $tests_totales++;
    
    $resultado = analizar_texto($input);
    $tipo_obtenido = $resultado['tipo'];
    
    // Verificar tipo
    $tipo_correcto = ($tipo_obtenido === $tipo_esperado);
    
    // Verificar funcionamiento si se especifica
    $funcionamiento_ok = true;
    if ($debe_funcionar !== null) {
        if ($debe_funcionar) {
            $funcionamiento_ok = in_array($tipo_obtenido, ['palindromo', 'anagrama']);
        } else {
            $funcionamiento_ok = in_array($tipo_obtenido, ['no-palindromo', 'no-anagrama', 'error']);
        }
    }
    
    $test_pasa = $tipo_correcto && $funcionamiento_ok;
    
    if ($test_pasa) {
        echo "PASS: $descripcion\n";
        $tests_pasados++;
    } else {
        echo "FAIL: $descripcion\n";
        $error_info = [
            'descripcion' => $descripcion,
            'input' => $input,
            'esperado' => $tipo_esperado,
            'obtenido' => $tipo_obtenido,
            'mensaje' => $resultado['mensaje'] ?? 'Sin mensaje'
        ];
        $errores[] = $error_info;
        
        echo "   Input: \"$input\"\n";
        echo "   Esperado: $tipo_esperado\n";
        echo "   Obtenido: $tipo_obtenido\n";
        echo "   Mensaje: " . ($resultado['mensaje'] ?? 'Sin mensaje') . "\n";
    }
    echo "\n";
}

// ========================================
//  1: TESTS DE PALÍNDROMOS
// ========================================

echo "GRUPO 1: TESTS DE PALÍNDROMOS (1 palabra)\n";
echo "==========================================\n";

test("Palíndromo simple 'ana'", "ana", "palindromo", true);
test("Palíndromo simple 'oso'", "oso", "palindromo", true);
test("NO palíndromo 'hola'", "hola", "no-palindromo", false);
test("NO palíndromo 'casa'", "casa", "no-palindromo", false);
test("Palíndromo con mayúscula 'Ana'", "Ana", "palindromo", true);
test("Palíndromo todo mayúsculas 'OSO'", "OSO", "palindromo", true);
test("Palíndromo mixto 'AnA'", "AnA", "palindromo", true);
test("Palíndromo largo 'reconocer'", "reconocer", "palindromo", true);
test("Palíndromo largo 'sometemos'", "sometemos", "palindromo", true);
test("Una sola letra 'a'", "a", "palindromo", true);
test("Una sola letra 'Z'", "Z", "palindromo", true);
test("Palíndromo con números 'a1a'", "a1a", "palindromo", true);
test("Palíndromo con símbolos 'a-n-a'", "a-n-a", "palindromo", true);

// ========================================
//  2: TESTS DE ANAGRAMAS  
// ========================================

echo "GRUPO 2: TESTS DE ANAGRAMAS (2 palabras)\n";
echo "=========================================\n";

test("Anagrama simple 'amor roma'", "amor roma", "anagrama", true);
test("Anagrama simple 'evil live'", "evil live", "anagrama", true);
test("NO anagrama 'casa mesa'", "casa mesa", "no-anagrama", false);
test("NO anagrama 'perro gato'", "perro gato", "no-anagrama", false);
test("Anagrama mayúsculas 'AMOR ROMA'", "AMOR ROMA", "anagrama", true);
test("Anagrama mixto 'Amor Roma'", "Amor Roma", "anagrama", true);
test("Anagrama mixto 'EVIL live'", "EVIL live", "anagrama", true);
test("Anagrama largo 'listen silent'", "listen silent", "anagrama", true);
test("Anagrama largo 'elbow below'", "elbow below", "anagrama", true);
test("Diferente longitud 'casa casas'", "casa casas", "no-anagrama", false);
test("Diferente longitud 'amor amores'", "amor amores", "no-anagrama", false);
test("Anagrama con repetición 'aab aba'", "aab aba", "anagrama", true);
test("Anagrama repetición compleja 'aabbcc ccbbaa'", "aabbcc ccbbaa", "anagrama", true);
test("Anagrama con símbolos 'a-mor r.oma'", "a-mor r.oma", "anagrama", true);
test("Anagrama con números '1amor roma1'", "1amor roma1", "anagrama", true);

// ========================================
//  3: TESTS DE ERRORES
// ========================================

echo "GRUPO 3: TESTS DE MANEJO DE ERRORES\n";
echo "===================================\n";

test("Entrada completamente vacía", "", "error");
test("Solo espacios en blanco", "   ", "error");
test("Solo espacios y tabs", " \t \n ", "error");
test("Tres palabras 'una dos tres'", "una dos tres", "error");
test("Cuatro palabras 'esto es muy largo'", "esto es muy largo", "error");
test("Muchas palabras 'a b c d e f g'", "a b c d e f g", "error");
test("Una palabra vacía y una real ' ana'", " ana", "palindromo", true);
test("Espacios múltiples 'amor  roma'", "amor  roma", "anagrama", true);

// ========================================
//  4: TESTS DE CASOS EDGE
// ========================================

echo "GRUPO 4: TESTS DE CASOS EDGE\n";
echo "============================\n";

test("Palabra con espacios extra '  ana  '", "  ana  ", "palindromo", true);
test("Anagrama con espacios '  amor   roma  '", "  amor   roma  ", "anagrama", true);
test("Múltiples espacios 'ana    ', 'ana    '", "ana    ", "palindromo", true);
test("Palíndromo con puntuación 'a,n.a'", "a,n.a", "palindromo", true);
test("Anagrama con puntuación 'a,m.or r!o@ma'", "a,m.or r!o@ma", "anagrama", true);
test("Palabra muy corta ''", "", "error");
test("Dos palabras muy cortas 'a b'", "a b", "no-anagrama", false);
test("Una letra vs dos letras 'a ab'", "a ab", "no-anagrama", false);
test("Palíndromo simple sin acentos 'ana'", "ana", "palindromo", true);

// ========================================
//  5: TESTS DE DEBUG INFO
// ========================================

echo "GRUPO 5: VERIFICAR DEBUG INFO\n";
echo "=============================\n";

function test_debug($descripcion, $input, $debe_tener_debug = true) {
    global $tests_pasados, $tests_totales;
    
    $tests_totales++;
    $resultado = analizar_texto($input);
    
    $tiene_debug = isset($resultado['debug']);
    $test_pasa = ($tiene_debug === $debe_tener_debug);
    
    if ($test_pasa) {
        echo "PASS: $descripcion\n";
        $tests_pasados++;
        
        if ($tiene_debug && $debe_tener_debug) {
            if (isset($resultado['debug']['palabra1'])) {
                echo "   Debug anagrama: {$resultado['debug']['explicacion']}\n";
            } else {
                echo "   Debug palíndromo: {$resultado['debug']['explicacion']}\n";
            }
        }
    } else {
        echo "FAIL: $descripcion\n";
        echo "   Esperaba debug: " . ($debe_tener_debug ? 'SÍ' : 'NO') . "\n";
        echo "   Tiene debug: " . ($tiene_debug ? 'SÍ' : 'NO') . "\n";
    }
    echo "\n";
}

test_debug("Debug info para palíndromo", "ana", true);
test_debug("Debug info para anagrama", "amor roma", true);
test_debug("Debug info para error (no debug)", "", false);

// ========================================
//  6: TESTS DE INTEGRACIÓN
// ========================================

echo "GRUPO 6: TESTS DE INTEGRACIÓN\n";
echo "=============================\n";

function test_completo($descripcion, $input, $verificaciones) {
    global $tests_pasados, $tests_totales;
    
    $tests_totales++;
    $resultado = analizar_texto($input);
    
    $todo_ok = true;
    $detalles = [];
    
    foreach ($verificaciones as $campo => $valor_esperado) {
        if (isset($resultado[$campo])) {
            if ($resultado[$campo] === $valor_esperado) {
                $detalles[] = "✓ $campo correcto";
            } else {
                $detalles[] = "✗ $campo incorrecto (esperaba: $valor_esperado, obtuvo: {$resultado[$campo]})";
                $todo_ok = false;
            }
        } else {
            $detalles[] = "✗ $campo faltante";
            $todo_ok = false;
        }
    }
    
    if ($todo_ok) {
        echo "PASS: $descripcion\n";
        $tests_pasados++;
    } else {
        echo "FAIL: $descripcion\n";
        foreach ($detalles as $detalle) {
            echo "   $detalle\n";
        }
    }
    echo "\n";
}

test_completo(
    "Integración completa palíndromo", 
    "ana",
    [
        'tipo' => 'palindromo',
        'mensaje' => '"ana" ES un palíndromo',
        'detalle' => 'Se lee igual al derecho y al revés'
    ]
);

test_completo(
    "Integración completa anagrama",
    "amor roma", 
    [
        'tipo' => 'anagrama',
        'mensaje' => '"amor" y "roma" SON anagramas',
        'detalle' => 'Tienen las mismas letras en diferente orden'
    ]
);

test_completo(
    "Integración completa error",
    "",
    [
        'tipo' => 'error',
        'mensaje' => 'Escribe algo para analizar'
    ]
);

// ========================================
// RESULTADOS FINALES
// ========================================

echo "RESULTADOS FINALES\n";
echo "==================\n";

$porcentaje = $tests_totales > 0 ? round(($tests_pasados / $tests_totales) * 100, 1) : 0;

echo "Estadísticas:\n";
echo "   Tests ejecutados: $tests_totales\n";
echo "   Tests pasados: $tests_pasados\n";
echo "   Tests fallidos: " . ($tests_totales - $tests_pasados) . "\n";
echo "   Porcentaje éxito: $porcentaje%\n\n";

if ($tests_pasados === $tests_totales) {
    echo "TODOS LOS TESTS PASAN\n";
    echo "---------------------\n";
    echo "Funcionalidad de palíndromos: PERFECTA\n";
    echo "Funcionalidad de anagramas: PERFECTA\n";
    echo "Manejo de errores: ROBUSTO\n";
    echo "Casos edge: CUBIERTOS\n";
    echo "Debug info: COMPLETA\n";
    echo "Integración: SIN PROBLEMAS\n\n";
} else {
    echo "ATENCION: ALGUNOS TESTS FALLARON\n";
    echo "--------------------------------\n";
    echo "Errores encontrados: " . count($errores) . "\n\n";
    
    if (!empty($errores)) {
        echo "RESUMEN DE ERRORES:\n";
        echo "-------------------\n";
        foreach ($errores as $i => $error) {
            echo ($i + 1) . ". {$error['descripcion']}\n";
            echo "   Input: \"{$error['input']}\"\n";
            echo "   Esperado: {$error['esperado']} | Obtenido: {$error['obtenido']}\n\n";
        }
    }
}

echo "RECORDATORIO TDD:\n";
echo "-----------------\n";
echo "RED: Escribir test que falle\n";
echo "GREEN: Escribir código mínimo que pase\n";
echo "REFACTOR: Mejorar código manteniendo tests verdes\n\n";
?>
