<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../modelos/PostModelo.php';
require_once __DIR__ . '/../../modelos/SeguidorModelo.php';
require_once __DIR__ . '/../../modelos/UsuarioModelo.php';

$postModelo      = new PostModelo();
$seguidorModelo  = new SeguidorModelo();
$usuarioModelo   = new UsuarioModelo();

$usuarioId        = $_SESSION['usuario_id'];
$usuarioNome      = $_SESSION['usuario_nome'] ?? '';
$usuarioUsername  = $_SESSION['usuario_username'] ?? '';

$dadosUsuarioLogado = $usuarioModelo->buscarPorId($usuarioId);
$fotoUsuarioLogado  = $dadosUsuarioLogado['foto'] ?? null;

$posts         = $postModelo->buscarPostsDoFeed($usuarioId);
$seguindo      = $seguidorModelo->listarSeguindo($usuarioId);
$postsCurtidos = $_SESSION['posts_curtidos'] ?? [];

$erro_post = $_SESSION['erro_post'] ?? '';
unset($_SESSION['erro_post']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feed - Rede Social</title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <header class="topo">
        <h1>Feed</h1>
        <div class="usuario-logado">
            <div class="avatar-header">
                <?php if (!empty($fotoUsuarioLogado)): ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($fotoUsuarioLogado); ?>" alt="Foto do usuário">
                <?php else: ?>
                    <img src="../../publico/default_user.png" alt="Foto padrão">
                <?php endif; ?>
            </div>
            <span>Olá, <?php echo htmlspecialchars($usuarioNome); ?> (@<?php echo htmlspecialchars($usuarioUsername); ?>)</span>
            |
            <a href="../../controladores/AutenticacaoControlador.php?acao=logout">Sair</a>
        </div>
    </header>

    <section class="seguindo">
        <h2>Você está seguindo</h2>

        <?php if (empty($seguindo)): ?>
            <p>Você ainda não segue ninguém.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($seguindo as $s): ?>
                    <li style="margin-bottom:6px;">
                        <a href="../perfil/perfil_publico.php?id=<?php echo (int)$s['id']; ?>">
                            <?php echo htmlspecialchars($s['nome']); ?>
                        </a>
                        (@<?php echo htmlspecialchars($s['username']); ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="novo-post">
        <h2>Criar novo post</h2>

        <?php if (!empty($erro_post)): ?>
            <div class="erro"><?php echo htmlspecialchars($erro_post); ?></div>
        <?php endif; ?>

        <form action="../../controladores/PostControlador.php?acao=criar" method="post">
            <textarea name="conteudo" rows="3" placeholder="O que você está pensando?"></textarea>
            <input type="submit" value="Publicar">
        </form>
    </section>

    <section class="lista-posts">
        <h2>Posts do feed</h2>

        <?php if (empty($posts)): ?>
            <p>Você ainda não tem posts no feed. Siga alguém ou crie o primeiro post! 😊</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <?php
                    $postId   = (int)$post['post_id'];
                    $jaCurtiu = in_array($postId, $postsCurtidos, true);
                ?>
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
                            <strong>
                                <a href="../perfil/perfil_publico.php?id=<?php echo (int)$post['usuario_id']; ?>">
                                    <?php echo htmlspecialchars($post['nome']); ?>
                                </a>
                            </strong>
                            <span>
                                <a href="../perfil/perfil_publico.php?id=<?php echo (int)$post['usuario_id']; ?>">
                                    @<?php echo htmlspecialchars($post['username']); ?>
                                </a>
                            </span>
                            <small>
                                - <?php echo date('d/m/Y H:i', strtotime($post['data_criacao'])); ?>
                            </small>
                        </div>
                    </header>

                    <p><?php echo nl2br(htmlspecialchars($post['conteudo'])); ?></p>

                    <div class="acoes-post">
                        <span><?php echo (int)$post['curtidas']; ?> curtidas</span>

                        <form action="../../controladores/PostControlador.php?acao=curtir" method="post" style="display:inline;">
                            <input type="hidden" name="post_id" value="<?php echo $postId; ?>">
                            <button type="submit" <?php echo $jaCurtiu ? 'disabled' : ''; ?>>
                                Curtir
                            </button>
                        </form>

                        <form action="../../controladores/PostControlador.php?acao=descurtir" method="post" style="display:inline;">
                            <input type="hidden" name="post_id" value="<?php echo $postId; ?>">
                            <button type="submit" <?php echo $jaCurtiu ? '' : 'disabled'; ?>>
                                Remover curtida
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <footer>
        <p><a href="../perfil/perfil.php">Meu perfil</a> | <a href="../pesquisa/pesquisa.php">Pesquisar usuários</a></p>
    </footer>
</div>
</body>
</html>