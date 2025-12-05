<?php
session_start();

require_once __DIR__ . '/../modelos/UsuarioModelo.php';
require_once __DIR__ . '/../config/config.php';

class UsuarioControlador
{
    private $usuarioModelo;

    public function __construct()
    {
        $this->usuarioModelo = new UsuarioModelo();
    }

    public function atualizarPerfil()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        $id = $_SESSION['usuario_id'];

        $nome      = trim($_POST['nome'] ?? '');
        $username  = trim($_POST['username'] ?? '');
        $data_nasc = $_POST['data_nascimento'] ?? '';
        $genero    = $_POST['genero'] ?? '';

        $erros = [];

        if ($nome === '' || $username === '' || $data_nasc === '' || $genero === '') {
            $erros[] = 'Todos os campos são obrigatórios.';
        }

        if ($this->usuarioModelo->usernameEmUsoPorOutro($username, $id)) {
            $erros[] = 'Esse nome de usuário já está em uso.';
        }

        $generos_validos = ['feminino', 'masculino', 'outro'];
        if (!in_array($genero, $generos_validos)) {
            $erros[] = 'Gênero inválido.';
        }

        if (!strtotime($data_nasc)) {
            $erros[] = 'Data de nascimento inválida.';
        }

        if (!empty($erros)) {
            $_SESSION['erros_perfil'] = $erros;
            $_SESSION['dados_perfil'] = $_POST;
            header('Location: ../visoes/perfil/editar_perfil.php');
            exit;
        }

        $this->usuarioModelo->atualizarPerfil($id, [
            'nome'            => $nome,
            'username'        => $username,
            'data_nascimento' => $data_nasc,
            'genero'          => $genero
        ]);

        $_SESSION['usuario_nome']     = $nome;
        $_SESSION['usuario_username'] = $username;

        $_SESSION['mensagem_sucesso_perfil'] = 'Perfil atualizado com sucesso!';
        header('Location: ../visoes/perfil/perfil.php');
        exit;
    }

    public function atualizarFoto()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        $id = $_SESSION['usuario_id'];

        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['erro_foto'] = 'Envie uma imagem válida.';
            header('Location: ../visoes/perfil/editar_perfil.php');
            exit;
        }

        $fileTmp  = $_FILES['foto']['tmp_name'];
        $fileType = mime_content_type($fileTmp);

        if (!in_array($fileType, ['image/jpeg', 'image/png', 'image/gif'])) {
            $_SESSION['erro_foto'] = 'Formato de imagem inválido. Use JPG, PNG ou GIF.';
            header('Location: ../visoes/perfil/editar_perfil.php');
            exit;
        }

        $fotoBlob = file_get_contents($fileTmp);
        $this->usuarioModelo->atualizarFoto($id, $fotoBlob);

        $_SESSION['mensagem_sucesso_perfil'] = 'Foto de perfil atualizada com sucesso!';
        header('Location: ../visoes/perfil/perfil.php');
        exit;
    }

    public function removerFoto()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ../visoes/auth/login.php');
            exit;
        }

        $id = $_SESSION['usuario_id'];

        $this->usuarioModelo->removerFoto($id);

        $_SESSION['mensagem_sucesso_perfil'] = 'Foto removida com sucesso!';
        header('Location: ../visoes/perfil/perfil.php');
        exit;
    }
}

// Roteamento
$acao = $_GET['acao'] ?? '';

$controlador = new UsuarioControlador();

if ($acao === 'atualizar') {
    $controlador->atualizarPerfil();
} elseif ($acao === 'foto') {
    $controlador->atualizarFoto();
} elseif ($acao === 'remover_foto') {
    $controlador->removerFoto();
} else {
    header('Location: ../visoes/perfil/perfil.php');
    exit;
}