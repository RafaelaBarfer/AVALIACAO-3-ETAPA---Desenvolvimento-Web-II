<?php
require_once __DIR__ . '/../modelos/PostModelo.php';
require_once __DIR__ . '/../config/config.php';

class PostControlador
{
    private $postModelo;

    public function __construct()
    {
        $this->postModelo = new PostModelo();
    }

    // Criar novo post
    public function criar()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        $usuarioId = $_SESSION['usuario_id'];
        $conteudo  = trim($_POST['conteudo'] ?? '');

        if ($conteudo === '') {
            $_SESSION['erro_post'] = 'O campo de post não pode estar vazio.';
            header('Location: ../visoes/feed/feed.php');
            exit;
        }

        $this->postModelo->criarPost($usuarioId, $conteudo);
        header('Location: ../visoes/feed/feed.php');
        exit;
    }

    // Curtir post (apenas 1x por usuário)
    public function curtir()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        if (!isset($_SESSION['posts_curtidos'])) {
            $_SESSION['posts_curtidos'] = [];
        }

        $postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

        if ($postId > 0 && !in_array($postId, $_SESSION['posts_curtidos'], true)) {
            // Ainda não curtiu -> pode curtir
            $this->postModelo->curtirPost($postId);
            $_SESSION['posts_curtidos'][] = $postId;
        }

        header('Location: ../visoes/feed/feed.php');
        exit;
    }

    // Remover curtida (só se já tiver curtido antes)
    public function descurtir()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        if (!isset($_SESSION['posts_curtidos'])) {
            $_SESSION['posts_curtidos'] = [];
        }

        $postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

        if ($postId > 0 && in_array($postId, $_SESSION['posts_curtidos'], true)) {
            // Só remove curtida se tiver curtido antes
            $this->postModelo->descurtirPost($postId);

            // Remove o postId da lista de curtidos na sessão
            $_SESSION['posts_curtidos'] = array_values(array_filter(
                $_SESSION['posts_curtidos'],
                function ($id) use ($postId) {
                    return (int)$id !== $postId;
                }
            ));
        }

        header('Location: ../visoes/feed/feed.php');
        exit;
    }
}

// ROTEAMENTO SIMPLES
$acao = $_GET['acao'] ?? '';

$controlador = new PostControlador();

switch ($acao) {
    case 'criar':
        $controlador->criar();
        break;

    case 'curtir':
        $controlador->curtir();
        break;

    case 'descurtir':
        $controlador->descurtir();
        break;

    default:
        header('Location: ../visoes/feed/feed.php');
        exit;
}