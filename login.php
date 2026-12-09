<?php
// login.php - tela de entrada no sistema
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistema</title>
<link rel="stylesheet" href="../../css/formulario.css">
</head>
<body>
<h2>Entrar</h2>
<form action="../../controller/UsuarioController.php" method="POST" class="form-pequeno">
<input type="hidden" name="acao" value="login">
<label>E-mail:</label>
<input type="email" name="email" placeholder="Digite seu e-mail" required>
<label>Senha:</label>
<input type="password" name="senha" placeholder="Digite sua senha" required>
<button type="submit" class="btn-largo">Entrar</button>
<p class="rodape-form">
Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a><br>
<a href="../../index.php">Voltar à página inicial</a>
</p>
</form>
</body>
</html>