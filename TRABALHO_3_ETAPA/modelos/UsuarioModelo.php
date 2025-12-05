<?php
require_once __DIR__ . '/../config/config.php';

class UsuarioModelo
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorUsername($username)
    {
        $sql = "SELECT * FROM usuarios WHERE username = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT id, nome, username, email, data_nascimento, genero, data_cadastro, foto
                FROM usuarios
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criarUsuario($dados)
    {
        $sql = "INSERT INTO usuarios 
                (nome, username, email, senha, data_nascimento, genero) 
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['username'],
            $dados['email'],
            password_hash($dados['senha'], PASSWORD_DEFAULT),
            $dados['data_nascimento'],
            $dados['genero']
        ]);
    }

    public function autenticar($email, $senha)
    {
        $usuario = $this->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }

        return false;
    }

    public function atualizarPerfil($id, $dados)
    {
        $sql = "UPDATE usuarios 
                SET nome = ?, username = ?, data_nascimento = ?, genero = ?
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['username'],
            $dados['data_nascimento'],
            $dados['genero'],
            $id
        ]);
    }

    public function atualizarFoto($id, $fotoBlob)
    {
        $sql = "UPDATE usuarios SET foto = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$fotoBlob, $id]);
    }

    public function usernameEmUsoPorOutro($username, $idAtual)
    {
        $sql = "SELECT id FROM usuarios WHERE username = ? AND id <> ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$username, $idAtual]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function removerFoto($id)
    {
        $sql = "UPDATE usuarios SET foto = NULL WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}