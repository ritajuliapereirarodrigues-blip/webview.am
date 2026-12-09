<?php
// excluir.php - excluir usuário (recebe o POST do botão Excluir do painel)
require_once __DIR__ . "/../includes/protecao.php";
require_once __DIR__ . "/../../model/Usuario.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST["acao"] ?? "") !== "excluir") {
    header("Location: ../painel.php");
    exit;
}

if (!in_array($_SESSION["perfil"] ?? "", ["ADMIN", "GERENTE"], true)) {
    header("Location: ../painel.php?mensagem=sem_permissao");
    exit;
}

$id_usuario = filter_input(INPUT_POST, "id_usuario", FILTER_VALIDATE_INT);
if (!$id_usuario || $id_usuario < 1) {
    header("Location: ../painel.php?mensagem=id_invalido");
    exit;
}

if ($id_usuario == $_SESSION["id_usuario"]) {
    header("Location: ../painel.php?mensagem=proprio");
    exit;
}

try {
    $usuario = new Usuario();
    if (!$usuario->excluir($id_usuario)) {
        header("Location: ../painel.php?mensagem=nao_encontrado");
        exit;
    }

    header("Location: ../painel.php?mensagem=excluido");
} catch (PDOException $e) {
    header("Location: ../painel.php?mensagem=erro_excluir");
}
exit;