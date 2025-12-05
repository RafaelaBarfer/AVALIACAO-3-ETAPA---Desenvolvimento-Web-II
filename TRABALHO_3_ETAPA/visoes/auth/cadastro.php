<?php
session_start();

$erros = $_SESSION['erros_cadastro'] ?? [];
unset($_SESSION['erros_cadastro']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/../parciais/cabecalho.php'; ?>

    <h2>Criar conta</h2>

    <?php if (!empty($erros)): ?>
        <div class="erro">
            <ul>
                <?php foreach ($erros as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="../../controladores/AutenticacaoControlador.php?acao=cadastrar">
        <label>Nome completo</label>
        <input type="text" name="nome" required>

        <label>Nome de usuário</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Senha</label>
        <input type="password" name="senha" required>

        <label>Confirmar senha</label>
        <input type="password" name="confirmar_senha" required>

        <label>Data de nascimento</label>
        <input type="date" name="data_nascimento" required>

        <label>Gênero</label>
        <select name="genero" required>
            <option value="masculino">Masculino</option>
            <option value="feminino">Feminino</option>
            <option value="outro">Outro</option>
        </select>

        <input type="submit" value="Cadastrar">
    </form>

    <p>Já tem conta? <a href="login.php">Faça login</a></p>

    <?php include __DIR__ . '/../parciais/rodape.php'; ?>
</div>

</body>
</html>