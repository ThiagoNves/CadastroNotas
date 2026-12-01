<?php
session_start();

if (!isset($_SESSION["notas_alunos"])){
    $_SESSION["notas_alunos"]=[];
}

$aluno=trim($_POST["aluno"]?? "");
$disciplina=trim($_POST["disciplina"]?? "");
$nota=$_POST["nota"]?? "";

if($aluno === "" || $disciplina ==="" || $nota ==="" ||
!is_numeric($nota) || (float)$nota < 0 || (float)$nota > 10){
    exit ("Dados inválidos. Volte ao formulário e tente novamente.");
}

$_SESSION["notas_alunos"][]=[
    "id"=> uniqid(),
    "aluno"=> $aluno,
    "disciplina" => $disciplina,
    "nota" => (float)$nota,
    "alterado_em" => date("d/m/Y H:i")
];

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
registrarHistorico(
    "Nota cadastrada para " . $aluno .
    " na disciplina " . $disciplina
);

header("Location: listar_notas.php");
exit;
?>