<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../modelos/UsuarioModelo.php';

$usuarioModelo = new UsuarioModelo();
$usuario = $usuarioModelo->buscarPorId($_SESSION['usuario_id']);

$mensagem = $_SESSION['mensagem_sucesso_perfil'] ?? '';
unset($_SESSION['mensagem_sucesso_perfil']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu perfil</title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/../parciais/cabecalho.php'; ?>

    <?php if (!empty($mensagem)): ?>
        <div class="sucesso"><?php echo htmlspecialchars($mensagem); ?></div>
    <?php endif; ?>

    <section class="perfil-info">
        <?php if (!empty($usuario['foto'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode($usuario['foto']); ?>" alt="Foto de perfil">
        <?php else: ?>
            <img src="../../publico/default_user.png" alt="Foto padrão">
        <?php endif; ?>

        <h2><?php echo htmlspecialchars($usuario['nome']); ?></h2>
        <p>@<?php echo htmlspecialchars($usuario['username']); ?></p>
        <p><?php echo htmlspecialchars($usuario['email']); ?></p>
        <p>Nasc.: <?php echo date('d/m/Y', strtotime($usuario['data_nascimento'])); ?></p>
        <p>Gênero: <?php echo htmlspecialchars($usuario['genero']); ?></p>
        <p>Na rede desde: <?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?></p>
    </section>

    <button onclick="window.location.href='editar_perfil.php'">Editar perfil</button>

    <?php include __DIR__ . '/../parciais/rodape.php'; ?>
</div>

</body>
</html>