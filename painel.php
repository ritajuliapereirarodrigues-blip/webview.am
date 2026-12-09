<?php
// painel.php - tela principal do painel: lista de usuários
require_once __DIR__ . "/includes/protecao.php";
require_once __DIR__ . "/../model/Usuario.php";
$usuario = new Usuario();
$usuarios = $usuario->listar();
$mensagem = $_GET["mensagem"] ?? "";
$ehAdmin = in_array($_SESSION["perfil"], ["ADMIN", "GERENTE"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo - Sistema</title>
<link rel="stylesheet" href="../css/painel.css">
</head>
<body>
    <!-- menu próprio: os links partem de view/, sem ../ -->
<aside class="sidebar">
<div class="sidebar-brand">
<h2>Painel Admin</h2>
</div>
<ul class="sidebar-menu">
<li class="active"><a href="painel.php">Usuários</a></li>
<li><a href="clientes/listar.php">Clientes</a></li>
<li><a href="funcionarios/listar.php">Funcionários</a></li>
<li><a href="categorias/listar.php">Categorias</a></li>
<li><a href="produtos/listar.php">Produtos</a></li>
<li><a href="carrinho/loja.php">Carrinhos / Pedidos</a></li>
<li><a href="carrinho/loja.php">Ver loja</a></li>

</ul>
<div class="sidebar-footer">
<a href="../index.php">Tela Principal</a>
<a href="../controller/logout.php">Sair do Sistema</a>
</div>
</aside>
<div class="main-content">
<header>
<h1>Usuários</h1>
<div class="user-info">
Bem-vindo, <span><?php echo htmlspecialchars($_SESSION["nome"]); ?></span>
(<?php echo $_SESSION["perfil"]; ?>)
</div>
</header>
<div class="dashboard-container">
<?php if ($mensagem == "excluido") { ?>
<div class="mensagem">Usuário excluído com sucesso.</div>
<?php } elseif ($mensagem == "proprio") { ?>
<div class="mensagem mensagem-erro">
Você não pode excluir o seu próprio usuário.
</div>
<?php } elseif ($mensagem == "sem_permissao") { ?>
<div class="mensagem mensagem-erro">Somente ADMIN ou GERENTE podem fazer isso.</div>
<?php } elseif ($mensagem == "id_invalido") { ?>
<div class="mensagem mensagem-erro">ID de usuário inválido.</div>
<?php } elseif ($mensagem == "nao_encontrado") { ?>
<div class="mensagem mensagem-erro">Usuário não encontrado.</div>
<?php } elseif ($mensagem == "erro_excluir") { ?>
<div class="mensagem mensagem-erro">Não foi possível excluir o usuário. Verifique se há dados relacionados.</div>
<?php } ?>
<?php if ($ehAdmin) { ?>
<a href="usuarios/cadastro.php" class="btn-cadastrar">Cadastrar usuário</a>
<?php } ?>
<div class="table-section">
<h2>Usuários cadastrados</h2>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nome</th>
<th>E-mail</th>
<th>Perfil</th>
<th>Status</th>
<th></th>
<th></th>

</tr>
</thead>
<tbody>
<?php foreach ($usuarios as $u) { ?>
<tr>
<td><?php echo $u["id_usuario"]; ?></td>

<td><?php echo htmlspecialchars($u["nome"]); ?></td>
<td><?php echo htmlspecialchars($u["email"]); ?></td>
<td><?php echo $u["perfil"]; ?></td>
<td>

<?php if ($u["ativo"] == 1) { ?>
<span class="badge-ativo">Ativo</span>
<?php } else { ?>

<span class="badge-inativo">Inativo</span>

<?php } ?>
</td>
<td>

<a href="usuarios/alterar.php?id=<?php echo $u['id_usuario']; ?>"
class="btn-alterar">Alterar</a>
</td>
<td>
<form action="usuarios/excluir.php" method="POST"
onsubmit="return confirm('Excluir este usuário?');">
<input type="hidden" name="acao" value="excluir">

<input type="hidden" name="id_usuario"

value="<?php echo $u['id_usuario']; ?>">

<button type="submit" class="btn-excluir">Excluir</button>

</form>
</td>
</tr>
<?php } ?>
<?php if (count($usuarios) == 0) { ?>
<tr><td colspan="7">Nenhum usuário cadastrado.</td></tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
</body>
</html>