<?php
// alterar.php - alterar usuário (a senha não é alterada aqui)
require_once __DIR__ . "/../includes/protecao.php";
require_once __DIR__ . "/../../model/Usuario.php";
if (!in_array($_SESSION["perfil"], ["ADMIN", "GERENTE"])) {
header("Location: ../painel.php?mensagem=sem_permissao");
exit;
}
if (!isset($_GET["id"])) {
exit("ID não informado.");
}
$id = (int)$_GET["id"];
$usuario = new Usuario();
$dados = $usuario->buscarPorId($id);
if (!$dados) {
exit("Usuário não encontrado.");
}
$perfis = ["ADMIN" => "Administrador", "GERENTE" => "Gerente",
"FUNCIONARIO" => "Funcionário", "CLIENTE" => "Cliente"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Alterar Usuário</title>
<link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
<h2>Alterar Usuário</h2>
<form action="../../controller/UsuarioController.php" method="POST">
<input type="hidden" name="acao" value="alterar">
<input type="hidden" name="id_usuario" value="<?php echo $dados['id_usuario']; ?>">
<label>Nome:</label>
<input type="text" name="nome" maxlength="100" required
value="<?php echo htmlspecialchars($dados['nome']); ?>">
<label>E-mail:</label>
<input type="email" name="email" maxlength="100" required
value="<?php echo htmlspecialchars($dados['email']); ?>">
<label>Perfil:</label>
<select name="perfil">
<?php foreach ($perfis as $valor => $texto) { ?>
<option value="<?php echo $valor; ?>"
<?php echo $dados['perfil'] == $valor ? 'selected' : ''; ?>>
<?php echo $texto; ?>
</option>
<?php } ?>
</select>
<label>Status:</label>
<select name="ativo">
<option value="1" <?php echo $dados['ativo'] == 1 ? 'selected' : ''; ?>>Ativo</option>
<option value="0" <?php echo $dados['ativo'] == 0 ? 'selected' : ''; ?>>Inativo</option>
</select>
<button type="submit">Salvar Alteração</button>
<a href="../painel.php" class="btn-cancelar">Cancelar</a>
</form>
</body>
</html>