<?php
session_start();
$id = $_GET["id"]?? "";
$encontrado = null;

foreach ($_SESSION["notas_alunos"]?? [] as $registro){
    if($registro["id"]===$id){
        $encontrado = $registro;
        break;
    }
}

if($encontrado === null){
    exit("Registro não enontrado.");
}

function h($valor){
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar nota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Editar nota do aluno</h1>
        <form action="atualizar_nota.php" method="POST">
            <input type="hidden" name="id" value="<?=h($encontrado["id"])?>" required>

            <label>Nota do Aluno:</label>
            <input type="text" name="aluno" value="<?=h($encontrado["aluno"])?>" required>

            <label>Disciplina</label>
            <input type="text" name="disciplina" value="<?=h($encontrado["disciplina"])?>" required>

            <label>Nota (0 A 10): </label>
            <input type="number" name="nota" min="0" max="10" step="0.1" 
            value="<?=h($encontrado["nota"])?>" required>

            <button type="submit">Salvar alterção</button>
        </form>
    </main>
</body>
</html>