<?php
require_once __DIR__ . '/../modelos/UsuarioModelo.php';

class AutenticacaoControlador
{
    private $usuarioModelo;

    public function __construct()
    {
        $this->usuarioModelo = new UsuarioModelo();
    }

    // PROCESSAR CADASTRO
    public function cadastrar()
    {
        $erros = [];

        $nome      = trim($_POST['nome'] ?? '');
        $username  = trim($_POST['username'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $senha     = $_POST['senha'] ?? '';
        $confirma  = $_POST['confirmar_senha'] ?? '';
        $data_nasc = $_POST['data_nascimento'] ?? '';
        $genero    = $_POST['genero'] ?? '';

        // Validações
        if ($nome === '' || $username === '' || $email === '' || $senha === '' || $confirma === '' || $data_nasc === '' || $genero === '') {
            $erros[] = 'Todos os campos são obrigatórios.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Email inválido.';
        }

        if ($this->usuarioModelo->buscarPorEmail($email)) {
            $erros[] = 'Já existe um usuário com esse email.';
        }

        if ($this->usuarioModelo->buscarPorUsername($username)) {
            $erros[] = 'Nome de usuário já está em uso.';
        }

        if (strlen($senha) < 6 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[0-9]/', $senha)) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres, 1 letra maiúscula e 1 número.';
        }

        if ($senha !== $confirma) {
            $erros[] = 'Senha e confirmação não coincidem.';
        }

        // Gênero válido
        $generos_validos = ['feminino', 'masculino', 'outro'];
        if (!in_array($genero, $generos_validos)) {
            $erros[] = 'Gênero inválido.';
        }

        // Data de nascimento simples
        if (!strtotime($data_nasc)) {
            $erros[] = 'Data de nascimento inválida.';
        }

        if (!empty($erros)) {
            $_SESSION['erros_cadastro'] = $erros;
            $_SESSION['dados_cadastro'] = $_POST;
            header('Location: ../visoes/auth/cadastro.php');
            exit;
        }

        $this->usuarioModelo->criarUsuario([
            'nome'            => $nome,
            'username'        => $username,
            'email'           => $email,
            'senha'           => $senha,
            'data_nascimento' => $data_nasc,
            'genero'          => $genero
        ]);

        $_SESSION['mensagem_sucesso'] = 'Cadastro realizado com sucesso! Faça login.';
        header('Location: ../visoes/auth/login.php');
        exit;
    }

    // PROCESSAR LOGIN
    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuario = $this->usuarioModelo->autenticar($email, $senha);

        if ($usuario) {
            $_SESSION['usuario_id']       = $usuario['id'];
            $_SESSION['usuario_nome']     = $usuario['nome'];
            $_SESSION['usuario_username'] = $usuario['username'];

            header('Location: ../visoes/feed/feed.php');
            exit;
        } else {
            $_SESSION['erro_login'] = 'Email ou senha inválidos.';
            $_SESSION['email_login'] = $email;
            header('Location: ../visoes/auth/login.php');
            exit;
        }
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ../visoes/auth/login.php');
        exit;
    }
}

// ROTEAMENTO SIMPLES POR QUERY STRING
$acao = $_GET['acao'] ?? '';

$controlador = new AutenticacaoControlador();

if ($acao === 'cadastrar') {
    $controlador->cadastrar();
} elseif ($acao === 'login') {
    $controlador->login();
} elseif ($acao === 'logout') {
    $controlador->logout();
} else {
    header('Location: ../visoes/auth/login.php');
    exit;
}