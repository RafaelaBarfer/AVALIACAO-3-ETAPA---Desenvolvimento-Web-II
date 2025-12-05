<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuarioNome     = $_SESSION['usuario_nome']     ?? null;
$usuarioUsername = $_SESSION['usuario_username'] ?? null;
?>

<header class="topo">
    <h1>Rede Social</h1>

    <?php if ($usuarioNome): ?>
        <div class="usuario-logado">
            <span><?php echo htmlspecialchars($usuarioNome); ?> (@<?php echo htmlspecialchars($usuarioUsername); ?>)</span>
            |
            <a href="../../controladores/AutenticacaoControlador.php?acao=logout">Sair</a>
        </div>
    <?php endif; ?>
</header>