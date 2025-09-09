<?php
require_once 'funciones.php';

$resultado = null;
$input = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST['texto'] ?? '';
    $resultado = analizar_texto($input);
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Validador de Palabras - Grupo 02</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/ui.css" />
</head>
<body>
    <div class="bg-overlay"></div>

    <main class="shell">
        <header class="head">
            <h1>Validador de Palabras</h1>
            <p>Una palabra: palíndromo </p>
            <p>Dos palabras: anagrama</p>
        </header>

        <section class="panel">
            <form method="POST" class="form" autocomplete="off">
                <input
                    type="text"
                    name="texto"
                    class="input"
                    placeholder="Escribe una o dos palabras…"
                    value="<?php echo e($input); ?>"
                    required
                />
                <button type="submit" class="btn">Analizar</button>
            </form>

            <?php if ($resultado): ?>
                <?php
                    $tipo = $resultado['tipo'] ?? 'error';
                    
                    $tipo_class = 'neutral';
                    if ($tipo === 'palindromo')    $tipo_class = 'ok';
                    if ($tipo === 'anagrama')      $tipo_class = 'ok-alt';
                    if ($tipo === 'no-palindromo') $tipo_class = 'fail';
                    if ($tipo === 'no-anagrama')   $tipo_class = 'fail';
                    if ($tipo === 'error')         $tipo_class = 'warn';
                ?>
                <div class="card <?php echo $tipo_class; ?>" id="resultado">
                    <h2 class="card-title"><?php echo e($resultado['mensaje'] ?? ''); ?></h2>
                    <?php if (!empty($resultado['detalle'])): ?>
                        <p class="card-sub"><?php echo e($resultado['detalle']); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($resultado['debug'])): ?>
                        <button type="button" class="ghost" id="toggle-debug" aria-expanded="false">
                            Ver proceso interno
                        </button>
                        <div class="debug" id="debug">
                            <pre><?php echo e(print_r($resultado['debug'], true)); ?></pre>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>

        <footer class="foot">
            <small>Grupo 02 </small>
        </footer>
    </main>

    <script>
       
        document.addEventListener('DOMContentLoaded', () => {
            document.body.classList.add('ready');
            const input = document.querySelector('.input');
            if (input) input.focus();

            
            const btn = document.getElementById('toggle-debug');
            const box = document.getElementById('debug');
            if (btn && box) {
                btn.addEventListener('click', () => {
                    const open = box.classList.toggle('open');
                    btn.setAttribute('aria-expanded', String(open));
                    btn.textContent = open ? 'Ocultar proceso interno' : 'Ver proceso interno';
                });
            }

           
            const res = document.getElementById('resultado');
            if (res) {
                res.classList.add('pop');
                setTimeout(() => res.classList.remove('pop'), 600);
            }
        });
    </script>
</body>
</html>
