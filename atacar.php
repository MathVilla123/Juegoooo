<?php
session_start();

// Lista completa de objetos/preguntas
$objetos = [
    ["nombre" => "Bacteria", "correcto" => "atacar", "info" => "Los macrófagos fagocitan bacterias como defensa inicial."],
    ["nombre" => "Virus", "correcto" => "atacar", "info" => "Los linfocitos T y B atacan virus y producen anticuerpos."],
    ["nombre" => "Célula muscular", "correcto" => "no atacar", "info" => "Las células del propio cuerpo no deben ser atacadas."],
    ["nombre" => "Comida", "correcto" => "no atacar", "info" => "El sistema inmune normalmente no ataca alimentos (excepto en alergias)."],
    ["nombre" => "Célula infectada", "correcto" => "atacar", "info" => "Las células infectadas deben ser eliminadas por linfocitos T."],
    ["nombre" => "Glóbulo rojo", "correcto" => "no atacar", "info" => "Los glóbulos rojos son esenciales y no deben ser atacados."],
    ["nombre" => "Hongo patógeno", "correcto" => "atacar", "info" => "Los neutrófilos y macrófagos atacan hongos invasores."],
    ["nombre" => "Vacuna", "correcto" => "no atacar", "info" => "Las vacunas entrenan al sistema inmune sin causar enfermedad."],
    ["nombre" => "Célula cancerosa", "correcto" => "atacar", "info" => "Las células NK detectan y destruyen células cancerosas."],
    ["nombre" => "Órgano sano (riñón)", "correcto" => "no atacar", "info" => "Atacar órganos sanos puede causar enfermedades autoinmunes."],
    ["nombre" => "Parásito intestinal", "correcto" => "atacar", "info" => "El sistema inmune combate parásitos como lombrices o protozoos."],
    ["nombre" => "Aire limpio", "correcto" => "no atacar", "info" => "El sistema inmune no debe reaccionar al aire limpio inhalado."],
    ["nombre" => "Polen", "correcto" => "no atacar", "info" => "En personas sanas, el polen no debería activar una respuesta inmune."],
    ["nombre" => "Antígeno viral", "correcto" => "atacar", "info" => "Los linfocitos reconocen antígenos y activan la respuesta inmune."],
    ["nombre" => "Proteína muscular", "correcto" => "no atacar", "info" => "La proteína propia no debe ser reconocida como extraña."],
    ["nombre" => "Célula infectada por VIH", "correcto" => "atacar", "info" => "El sistema inmune intenta destruir las células infectadas, aunque el VIH evade esta respuesta."],
    ["nombre" => "Medicamento", "correcto" => "no atacar", "info" => "Los medicamentos no deben causar respuesta inmune, excepto si hay alergia."],
    ["nombre" => "Prótesis metálica", "correcto" => "no atacar", "info" => "Las prótesis deben integrarse sin provocar rechazo inmune."],
    ["nombre" => "Tumor", "correcto" => "atacar", "info" => "Las células tumorales deben ser destruidas por células NK y linfocitos T."],
    ["nombre" => "Helado", "correcto" => "no atacar", "info" => "Los alimentos comunes no deberían provocar reacción inmunológica."]
];

// Inicializar juego
if (!isset($_SESSION['puntos'])) {
    $_SESSION['puntos'] = 0;
    $_SESSION['salud'] = 100;
    $_SESSION['turno'] = 1;
    $_SESSION['mensaje'] = '';
    $_SESSION['info'] = '';
    $_SESSION['disponibles'] = $objetos;
    $_SESSION['objeto_actual'] = null;
}

// Elegir nuevo objeto si aún hay disponibles
if ($_SESSION['objeto_actual'] === null && !empty($_SESSION['disponibles'])) {
    $index = array_rand($_SESSION['disponibles']);
    $_SESSION['objeto_actual'] = $_SESSION['disponibles'][$index];
    unset($_SESSION['disponibles'][$index]); // Eliminar para que no se repita
}

// Procesar elección del jugador
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['eleccion']) && $_SESSION['objeto_actual']) {
        $eleccion = $_POST['eleccion'];
        $correcta = $_SESSION['objeto_actual']['correcto'];
        $info = $_SESSION['objeto_actual']['info'];

        if ($eleccion === $correcta) {
            $_SESSION['puntos'] += 10;
            $_SESSION['mensaje'] = "✅ ¡Correcto!";
        } else {
            $_SESSION['salud'] -= 10;
            $_SESSION['mensaje'] = "❌ ¡Incorrecto!";
        }

        $_SESSION['info'] = $info;
        $_SESSION['turno'] += 1;

        // Elegir nuevo objeto si hay disponibles
        $_SESSION['objeto_actual'] = null;
        if (!empty($_SESSION['disponibles'])) {
            $index = array_rand($_SESSION['disponibles']);
            $_SESSION['objeto_actual'] = $_SESSION['disponibles'][$index];
            unset($_SESSION['disponibles'][$index]);
        }
    }

    // Reiniciar juego
    if (isset($_POST['reiniciar'])) {
        session_destroy();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Fin del juego
$fin = ($_SESSION['salud'] <= 0 || $_SESSION['turno'] > count($objetos));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Atacar o no atacar</title>
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
            text-align: center;
            padding-top: 50px;
            color: #333;
        }

        .container {
            background: #2bacccff;
            padding: 30px;
            margin: 0 auto;
            width: 90%;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 1);
        }

        h1 {
            color: #1a5077ff;
            font-size: 32px;
        }

        .objeto {
            font-size: 24px;
            margin: 20px 0;
            color: #444;
        }

        .estado {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .info {
            font-size: 16px;
            margin-top: 10px;
            color: #666;
        }

        button {
            padding: 12px 30px;
            margin: 10px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background-color: #0077cc;
            color: white;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #005fa3;
        }

        .no-atacar {
            background-color: #999;
        }

        .no-atacar:hover {
            background-color: #777;
        }

        .fin {
            font-size: 20px;
            color: #cc0000;
            font-weight: bold;
        }

        .stats {
            margin-top: 10px;
            font-size: 16px;
            color: #222;
        }

        .reiniciar-btn {
            background-color: #00a859;
        }

        .reiniciar-btn:hover {
            background-color: #008e4a;
        }

        .fondo{
            background-image: url(https://c8.alamy.com/comp/PX87CD/set-of-bacterias-cells-microorganism-collection-flat-shapes-isolated-on-white-background-vector-illustration-PX87CD.jpg);
            background-size: 1800px;
        }

        .btn {
    padding: 10px 16px;
    background: #00a859;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}
    </style>
</head>
<body class="fondo">
    <div class="container">
        <h1>🦠 ¿Atacar o no atacar?</h1>

        <?php if (!$fin): ?>
            <p>Turno <?= $_SESSION['turno'] ?> de <?= count($objetos) ?></p>
            <div class="objeto">
                Objeto: <strong><?= $_SESSION['objeto_actual']['nombre'] ?? '...' ?></strong>
            </div>

            <form method="post">
                <button name="eleccion" value="atacar">🛡️ Atacar</button>
                <button name="eleccion" value="no atacar" class="no-atacar">🙅 No Atacar</button>
            </form>

            <div class="estado"><?= $_SESSION['mensaje'] ?></div>
            <div class="info"><?= $_SESSION['info'] ?></div>

            <div class="stats">
                Puntos: <?= $_SESSION['puntos'] ?> | Salud: <?= $_SESSION['salud'] ?>%
            </div>

        <?php else: ?>
            <div class="fin">
                <?php if ($_SESSION['salud'] <= 0): ?>
                    💀 El cuerpo fue dañado por errores del sistema inmune.
                <?php else: ?>
                    🎉 ¡Buen trabajo! Has completado el entrenamiento inmunológico.
                <?php endif; ?>
            </div>
            <p class="stats">Puntos finales: <?= $_SESSION['puntos'] ?> / <?= count($objetos) * 10 ?></p>

            <form method="post">
                <button name="reiniciar" class="reiniciar-btn">🔁 Jugar de nuevo</button>
            </form>
        <?php endif; ?>
        <br>
        <a class="btn" href="index.html">Volver al menu</a>
    </div>
</body>
</html>