<?php
session_start();

$erro = $_SESSION['erro_login'] ?? '';
unset($_SESSION['erro_login']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/../parciais/cabecalho.php'; ?>

    <h2>Login</h2>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="post" action="../../controladores/AutenticacaoControlador.php?acao=login">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Senha</label>
        <input type="password" name="senha" required>

        <input type="submit" value="Entrar">
    </form>

    <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>

    <?php include __DIR__ . '/../parciais/rodape.php'; ?>
</div>

</body>
</html>