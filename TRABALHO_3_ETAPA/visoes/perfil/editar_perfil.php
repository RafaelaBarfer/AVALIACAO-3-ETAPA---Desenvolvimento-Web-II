<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../modelos/UsuarioModelo.php';

$usuarioModelo = new UsuarioModelo();
$usuario = $usuarioModelo->buscarPorId($_SESSION['usuario_id']);

$erros     = $_SESSION['erros_perfil'] ?? [];
$erro_foto = $_SESSION['erro_foto'] ?? '';

unset($_SESSION['erros_perfil'], $_SESSION['erro_foto']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar perfil</title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/../parciais/cabecalho.php'; ?>

    <?php if (!empty($erros)): ?>
        <div class="erro">
            <ul>
                <?php foreach ($erros as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($erro_foto)): ?>
        <div class="erro"><?php echo htmlspecialchars($erro_foto); ?></div>
    <?php endif; ?>

    <h2>Editar dados</h2>

    <form action="../../controladores/UsuarioControlador.php?acao=atualizar" method="post">
        <label>Nome</label>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>

        <label>Usuário</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($usuario['username']); ?>" required>

        <label>Data de nascimento</label>
        <input type="date" name="data_nascimento" value="<?php echo htmlspecialchars($usuario['data_nascimento']); ?>" required>

        <label>Gênero</label>
        <select name="genero">
            <option value="masculino" <?php if ($usuario['genero']=='masculino') echo 'selected'; ?>>Masculino</option>
            <option value="feminino"  <?php if ($usuario['genero']=='feminino') echo 'selected'; ?>>Feminino</option>
            <option value="outro"     <?php if ($usuario['genero']=='outro') echo 'selected'; ?>>Outro</option>
        </select>

        <input type="submit" value="Salvar">
    </form>

    <h2>Foto de perfil</h2>

    <form action="../../controladores/UsuarioControlador.php?acao=foto" method="post" enctype="multipart/form-data">
        <input type="file" name="foto" accept="image/*" required>
        <input type="submit" value="Atualizar foto">
    </form>

    <form action="../../controladores/UsuarioControlador.php?acao=remover_foto" method="post">
        <button type="submit" style="margin-top:10px;background:#a00;">Remover foto</button>
    </form>

    <?php include __DIR__ . '/../parciais/rodape.php'; ?>
</div>

</body>
</html>