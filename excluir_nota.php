<?php
session_start();

$id = $_POST["id"]?? "";

foreach ($_SESSION["notas_alunos"] ?? [] as $indice => $registro){
    if($registro["id"] === $id){
    registrarHistorico(
    "Nota excluída do aluno " . $registro["aluno"] .
    " na disciplina " . $registro["disciplina"]
);   
    unset($_SESSION["notas_alunos"][$indice]);
        break;
    }
}

function registrarHistorico($mensagem) {
    if (!isset($_SESSION["historico"])) {
        $_SESSION["historico"] = [];
    }

    array_unshift($_SESSION["historico"], [
        "mensagem" => $mensagem,
        "data" => date("d/m/Y H:i")
    ]);

    $_SESSION["historico"] = array_slice(
        $_SESSION["historico"], 0, 5
    );
}

header("Location: listar_notas.php");
exit;


?>
