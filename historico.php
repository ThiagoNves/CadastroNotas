<?php
session_start();

$historico = $_SESSION["historico"] ?? [];

function h($valor) {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de operações</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Histórico de operações</h1>

        <?php if (empty($historico)): ?>
            <p>Nenhuma operação registrada.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($historico as $operacao): ?>
                    <li>
                        <?= h($operacao["data"]) ?>
                        -
                        <?= h($operacao["mensagem"]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <p>
            <a href="listar_notas.php">
                Voltar para as notas
            </a>
        </p>
    </main>
</body>
</html>