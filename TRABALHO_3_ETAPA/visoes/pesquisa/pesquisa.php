<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../modelos/SeguidorModelo.php';

$seguidorModelo = new SeguidorModelo();
$meuId = $_SESSION['usuario_id'];

$termo = $_GET['q'] ?? '';
$resultados = [];

if ($termo !== '') {
    $resultados = $seguidorModelo->pesquisarUsuarios($termo, $meuId);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pesquisar usuários</title>
    <link rel="stylesheet" href="../../publico/style.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/../parciais/cabecalho.php'; ?>

    <section>
        <form method="get" action="pesquisa.php">
            <label>Buscar usuário</label>
            <input type="text" name="q" value="<?php echo htmlspecialchars($termo); ?>" placeholder="Nome ou @usuário">
            <input type="submit" value="Pesquisar">
        </form>
    </section>

    <section class="lista-posts">
        <h2>Resultados</h2>

        <?php if ($termo === ''): ?>
            <p>Digite algo para pesquisar.</p>
        <?php elseif (empty($resultados)): ?>
            <p>Nenhum usuário encontrado.</p>
        <?php else: ?>
            <?php foreach ($resultados as $usuario): ?>
                <article class="post">
                    <header class="usuario-pesquisa">
                        <div class="avatar-pesquisa">
                            <?php if (!empty($usuario['foto'])): ?>
                                <img src="data:image/jpeg;base64,<?php echo base64_encode($usuario['foto']); ?>">
                            <?php else: ?>
                                <img src="../../publico/default_user.png">
                            <?php endif; ?>
                        </div>
                        <div>
                            <strong>
                                <a href="../perfil/perfil_publico.php?id=<?php echo $usuario['id']; ?>">
                                    <?php echo htmlspecialchars($usuario['nome']); ?>
                                </a>
                            </strong><br>
                            <span>@<?php echo htmlspecialchars($usuario['username']); ?></span>
                        </div>
                    </header>

                    <form action="../../controladores/SeguidorControlador.php?acao=<?php echo $usuario['sigo'] ? 'deixar_de_seguir' : 'seguir'; ?>" method="post">
                        <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                        <button><?php echo $usuario['sigo'] ? 'Deixar de seguir' : 'Seguir'; ?></button>
                    </form>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php include __DIR__ . '/../parciais/rodape.php'; ?>
</div>

</body>
</html>