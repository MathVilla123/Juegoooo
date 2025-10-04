<?php
session_start();

// ==== Configuración de preguntas ====
$questions = [
    [
        "q" => "¿Cuál célula produce anticuerpos?",
        "options" => ["Macrófagos", "Linfocitos B", "Eritrocitos", "Plaquetas"],
        "answer" => 1,
        "justification" => "Los linfocitos B son responsables de producir anticuerpos, que son proteínas que ayudan a identificar y neutralizar patógenos."
    ],
    [
        "q" => "¿Qué hace una vacuna?",
        "options" => ["Mata bacterias al instante", "Enseña al sistema inmune a reconocer patógenos", "Aumenta la enfermedad", "Reemplaza células"],
        "answer" => 1,
        "justification" => "Una vacuna prepara al sistema inmune para reconocer y atacar patógenos sin causar la enfermedad."
    ],
    [
        "q" => "¿Cuál de estos es un patógeno?",
        "options" => ["Virus", "Oxígeno", "Agua", "Proteínas nutritivas"],
        "answer" => 0,
        "justification" => "Un virus es un patógeno, es decir, un agente causante de enfermedades. El oxígeno, el agua y las proteínas no son patógenos."
    ],
    [
        "q" => "¿Cuál es la función principal del sistema inmune?",
        "options" => ["Regular la temperatura corporal", "Transportar oxígeno a los tejidos", "Defender al organismo contra patógenos", "Producir energía celular"],
        "answer" => 2,
        "justification" => "La función principal del sistema inmune es defender al organismo contra patógenos como bacterias, virus y hongos."
    ],
    [
        "q" => "El timo es esencial para la maduración de:",
        "options" => ["Linfocitos B", "Neutrófilos", "Células NK", "Linfocitos T"],
        "answer" => 3,
        "justification" => "El timo es donde los linfocitos T maduran antes de ser enviados a otras partes del cuerpo para combatir infecciones."
    ],
    [
        "q" => "Los anticuerpos también son conocidos como:",
        "options" => ["Inmunoglobulinas", "Citocinas", "Antígenos", "Péptidos de defensa"],
        "answer" => 0,
        "justification" => "Los anticuerpos son también llamados inmunoglobulinas, ya que son proteínas que ayudan a neutralizar patógenos."
    ],
    [
        "q" => "La primera línea de defensa del sistema inmune incluye:",
        "options" => ["Linfocitos T y B", "Interferones", "Anticuerpos", "Barreras físicas y químicas"],
        "answer" => 3,
        "justification" => "Las barreras físicas y químicas, como la piel y las mucosidades, constituyen la primera línea de defensa del sistema inmune."
    ],
    [
        "q" => "¿Qué moléculas presentan antígenos a los linfocitos T?",
        "options" => ["Receptores de anticuerpos", "Complejo mayor de histocompatibilidad (MHC)", "Citocinas", "Quimiocinas"],
        "answer" => 1,
        "justification" => "El complejo mayor de histocompatibilidad (MHC) presenta antígenos a los linfocitos T para que puedan reconocer y atacar a las células infectadas."
    ],
    [
        "q" => "¿Qué inmunoglobulina está asociada a reacciones alérgicas?",
        "options" => ["IgA", "IgE", "IgM", "IgG"],
        "answer" => 1,
        "justification" => "La inmunoglobulina IgE está involucrada en las reacciones alérgicas, ya que se une a los alérgenos y causa la liberación de histamina."
    ],
    [
        "q" => "¿Qué célula produce histamina en las reacciones alérgicas?",
        "options" => ["Neutrófilo", "Macrófago", "Mastocito", "Célula dendrítica"],
        "answer" => 2,
        "justification" => "Los mastocitos son las células que liberan histamina durante las reacciones alérgicas, lo que provoca los síntomas como picazón y enrojecimiento."
    ]
];

// ==== Iniciar juego ====
if (isset($_POST['start'])) {
    $_SESSION['score'] = 0;
    $_SESSION['currentQuestion'] = 0;
    $_SESSION['startTime'] = time();
    $_SESSION['answered'] = [];
}

// ==== Procesar respuesta ====
if (isset($_POST['answer'])) {
    $qIndex = $_SESSION['currentQuestion'];
    $selected = intval($_POST['answer']);
    $correct = $questions[$qIndex]['answer'];

    // Calcular puntos
    $timeTaken = time() - $_SESSION['startTime'];
    $base = ($selected === $correct) ? 100 : 0;
    $bonus = ($selected === $correct) ? max(0, (10 - $timeTaken)) * 10 : 0;
    $total = $base + $bonus;
    $_SESSION['score'] += $total;

    // Guardar detalles de la respuesta
    $_SESSION['answered'][] = [
        'question' => $questions[$qIndex]['q'],
        'selected' => $questions[$qIndex]['options'][$selected],
        'correct' => $questions[$qIndex]['options'][$correct],
        'isCorrect' => $selected === $correct,
        'justification' => $questions[$qIndex]['justification']
    ];

    // Avanzar a la siguiente pregunta
    $_SESSION['currentQuestion']++;
    $_SESSION['startTime'] = time();
}

// ==== Reiniciar ====
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini-Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: auto;
            margin-top: 200px;
        }
        .answer {
            margin: 8px 0;
        }
        .btn {
            padding: 10px 16px;
            background: #06b6d4;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #0891b2;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background: #e2e8f0;
            text-align: left;
        }
        td.correct {
            color: green;
            font-weight: bold;
        }
        td.incorrect {
            color: red;
            font-weight: bold;
        }
        .centrar {
            text-align: center;
        }
        .titulo {
            text-align: center;
        }
        .body {
            background-image: url(https://static.vecteezy.com/system/resources/previews/013/476/302/non_2x/seamless-science-pattern-background-with-molecular-basis-and-test-tube-icons-educational-pattern-design-for-backdrop-and-wallpaper-on-a-purple-background-minimal-science-pattern-free-vector.jpg);
            background-size: 2400px;
        }
    </style>
</head>
<body class="body">
<div class="card">
    <h2 class="titulo">Mini-quiz sobre el Sistema Inmune</h2>

    <?php if (!isset($_SESSION['currentQuestion'])): ?>
        <!-- Pantalla inicial -->
        <form method="post">
            <p class="centrar">
            <button class="btn" name="start">Comenzar Juego</button> <br><br><br>
            <a class="btn" href="index.html">Volver al menu</a>
            </p>
        </form>

    <?php elseif ($_SESSION['currentQuestion'] < count($questions)): ?>
        <!-- Pregunta actual -->
        <?php $q = $questions[$_SESSION['currentQuestion']]; ?>
        <p><strong>Pregunta <?= $_SESSION['currentQuestion'] + 1 ?>:</strong> <?= htmlspecialchars($q['q']) ?></p>
        <form method="post">
            <?php foreach ($q['options'] as $i => $option): ?>
                <div class="answer">
                    <button class="btn" type="submit" name="answer" value="<?= $i ?>">
                        <?= htmlspecialchars($option) ?>
                    </button>
                </div>
            <?php endforeach; ?>
        </form>

    <?php else: ?>
        <!-- Resultados -->
        <h3>¡Juego terminado!</h3>
        <p><strong>¡Felicidades, jugador!</strong> Obtuviste <?= $_SESSION['score'] ?> puntos.</p>

        <?php if (!empty($_SESSION['answered'])): ?>
            <h4>Resumen de preguntas:</h4>
            <table>
                <tr>
                    <th>Pregunta</th>
                    <th>Tu respuesta</th>
                    <th>Respuesta correcta</th>
                    <th>Resultado</th>
                    <th>Justificación</th>
                </tr>
                <?php foreach ($_SESSION['answered'] as $entry): ?>
                    <tr>
                        <td><?= htmlspecialchars($entry['question']) ?></td>
                        <td><?= htmlspecialchars($entry['selected']) ?></td>
                        <td><?= htmlspecialchars($entry['correct']) ?></td>
                        <td class="<?= $entry['isCorrect'] ? 'correct' : 'incorrect' ?>">
                            <?= $entry['isCorrect'] ? '✅ Correcto' : '❌ Incorrecto' ?>
                        </td>
                        <td><?= htmlspecialchars($entry['justification']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <form method="post" style="margin-top:20px;">
            <button class="btn" name="reset">Jugar de nuevo</button>
            <a class="btn" href="index.html">Volver al menu</a>
        </form>
    <?php endif; ?>

</div>
</body>
</html>
