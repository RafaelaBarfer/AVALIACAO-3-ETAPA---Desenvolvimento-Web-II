<?php
require_once __DIR__ . '/../modelos/SeguidorModelo.php';
require_once __DIR__ . '/../config/config.php';

class PesquisaControlador
{
    private $seguidorModelo;

    public function __construct()
    {
        $this->seguidorModelo = new SeguidorModelo();
    }

    public function seguir()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        $meuId     = $_SESSION['usuario_id'];
        $seguidoId = (int)($_POST['usuario_id'] ?? 0);

        if ($seguidoId > 0 && !$this->seguidorModelo->jaSigo($meuId, $seguidoId)) {
            $this->seguidorModelo->seguir($meuId, $seguidoId);
        }

        header('Location: ../visoes/pesquisa/pesquisa.php');
        exit;
    }

    public function deixarDeSeguir()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        $meuId     = $_SESSION['usuario_id'];
        $seguidoId = (int)($_POST['usuario_id'] ?? 0);

        if ($seguidoId > 0 && $this->seguidorModelo->jaSigo($meuId, $seguidoId)) {
            $this->seguidorModelo->deixarDeSeguir($meuId, $seguidoId);
        }

        header('Location: ../visoes/pesquisa/pesquisa.php');
        exit;
    }
}

$acao = $_GET['acao'] ?? '';
$controlador = new PesquisaControlador();

if ($acao === 'seguir') {
    $controlador->seguir();
} elseif ($acao === 'deixar_de_seguir') {
    $controlador->deixarDeSeguir();
} else {
    header('Location: ../visoes/pesquisa/pesquisa.php');
    exit;
}