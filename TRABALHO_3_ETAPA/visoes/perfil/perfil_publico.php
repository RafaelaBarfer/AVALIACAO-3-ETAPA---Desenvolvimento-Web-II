<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../modelos/UsuarioModelo.php';
require_once __DIR__ . '/../../modelos/SeguidorModelo.php';
require_once __DIR__ . '/../../modelos/PostModelo.php';

$usuarioModelo   = new UsuarioModelo();
$seguidorModelo  = new SeguidorModelo();
$postModelo      = new PostModelo();

$meuId    = $_SESSION['usuario_id'];
$perfilId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($perfilId <= 0) {
    header('Location: perfil.php');
    exit;
}

$usuario = $usuarioModelo->buscarPorId($perfilId);

if (!$usuario) {
    echo "<p style='color:white;'>Usuário não encontrado.</p>";
    exit;
}

$sigo = $seguidorModelo->jaSigo($meuId, $perfilId);
$postsUsuario = $postModelo->buscarPostsPorUsuario($perfilId);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil de <?php echo htmlspecialchars($usuario['nome']); ?></title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>
<div class="container">
    <header class="topo">
        <h1>Perfil de @<?php echo htmlspecialchars($usuario['username']); ?></h1>
        <div class="usuario-logado">
            <a href="../feed/feed.php">Voltar para o feed</a>
        </div>
    </header>

    <section class="perfil-info">
        <?php if (!empty($usuario['foto'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode($usuario['foto']); ?>" alt="Foto de perfil">
        <?php else: ?>
            <img src="../../publico/default_user.png" alt="Foto padrão">
        <?php endif; ?>

        <h2><?php echo htmlspecialchars($usuario['nome']); ?></h2>
        <p>@<?php echo htmlspecialchars($usuario['username']); ?></p>
        <p>Nasc.: <?php echo date('d/m/Y', strtotime($usuario['data_nascimento'])); ?></p>
        <p>Gênero: <?php echo htmlspecialchars($usuario['genero']); ?></p>

        <?php if ($meuId !== $perfilId): ?>
            <form action="../../controladores/PesquisaControlador.php?acao=<?php echo $sigo ? 'deixar_de_seguir' : 'seguir'; ?>" method="post" style="margin-top:10px;">
                <input type="hidden" name="usuario_id" value="<?php echo (int)$perfilId; ?>">
                <button type="submit">
                    <?php echo $sigo ? 'Deixar de seguir' : 'Seguir'; ?>
                </button>
            </form>
        <?php else: ?>
            <p style="margin-top:10px;">Este é o seu próprio perfil.</p>
        <?php endif; ?>
    </section>

    <section class="lista-posts">
        <h2>Posts de <?php echo htmlspecialchars($usuario['nome']); ?></h2>

        <?php if (empty($postsUsuario)): ?>
            <p>Esse usuário ainda não publicou nada.</p>
        <?php else: ?>
            <?php foreach ($postsUsuario as $post): ?>
                <article class="post">
                    <header>
                        <div class="avatar-post">
                            <?php if (!empty($post['foto_usuario'])): ?>
                                <img src="data:image/jpeg;base64,<?php echo base64_encode($post['foto_usuario']); ?>" alt="Foto do autor">
                            <?php else: ?>
                                <img src="../../publico/default_user.png" alt="Foto padrão">
                            <?php endif; ?>
                        </div>
                        <div>
                            <strong><?php echo htmlspecialchars($post['nome']); ?></strong>
                            <span>@<?php echo htmlspecialchars($post['username']); ?></span>
                            <small>
                                - <?php echo date('d/m/Y H:i', strtotime($post['data_criacao'])); ?>
                            </small>
                        </div>
                    </header>
                    <p><?php echo nl2br(htmlspecialchars($post['conteudo'])); ?></p>
                    <div class="acoes-post">
                        <span><?php echo (int)$post['curtidas']; ?> curtidas</span>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
</body>
</html>