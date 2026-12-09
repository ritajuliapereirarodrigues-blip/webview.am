<?php
// cadastro.php - cadastro de usuário
// Aberto a todos: quem se cadastra sozinho vira CLIENTE.
// ADMIN ou GERENTE logado no painel escolhe o perfil e o status.
session_start();
$ehAdmin = in_array($_SESSION["perfil"] ?? "", ["ADMIN", "GERENTE"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Usuário</title>
<link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
<h2>Cadastro de Usuário</h2>
<form action="../../controller/UsuarioController.php" method="POST" class="form-pequeno">
<input type="hidden" name="acao" value="cadastrar">
<label>Nome:</label>
<input type="text" name="nome" maxlength="100" required>
<label>E-mail:</label>
<input type="email" name="email" maxlength="100" required>
<label>Senha:</label>
<input type="password" name="senha" minlength="4" required>
<?php if ($ehAdmin) { ?>
<label>Perfil:</label>
<select name="perfil">
<option value="CLIENTE">Cliente</option>
<option value="FUNCIONARIO">Funcionário</option>
<option value="GERENTE">Gerente</option>
<option value="ADMIN">Administrador</option>
</select>
<label>Status:</label>
<select name="ativo">
<option value="1">Ativo</option>
<option value="0">Inativo</option>
</select>
<?php } ?>
<button type="submit" class="btn-largo">Cadastrar</button>
<p class="rodape-form">
<?php if ($ehAdmin) { ?>
<a href="../painel.php">Voltar ao painel</a>
<?php } else { ?>
Já tem conta? <a href="login.php">Entrar</a>
<?php } ?>
</p>
</form>
</body>
</html>