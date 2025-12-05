<?php
require_once __DIR__ . '/../config/config.php';

class PostModelo
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    // FEED: posts meus + de quem eu sigo (com foto do autor)
    public function buscarPostsDoFeed($usuarioId)
    {
        $sql = "
            SELECT 
                p.id AS post_id,
                p.conteudo,
                p.curtidas,
                p.data_criacao,
                u.id AS usuario_id,
                u.nome,
                u.username,
                u.foto AS foto_usuario
            FROM posts p
            INNER JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id IN (
                SELECT seguido_id
                FROM seguidores
                WHERE seguidor_id = ?
                UNION
                SELECT ?  -- o próprio usuário
            )
            ORDER BY p.data_criacao DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId, $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Criar novo post
    public function criarPost($usuarioId, $conteudo)
    {
        $sql = "INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$usuarioId, $conteudo]);
    }

    // Curtir post
    public function curtirPost($postId)
    {
        $sql = "UPDATE posts SET curtidas = curtidas + 1 WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$postId]);
    }

    // Remover curtida
    public function descurtirPost($postId)
    {
        $sql = "UPDATE posts 
                SET curtidas = GREATEST(curtidas - 1, 0)
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$postId]);
    }

    // POSTS DE UM USUÁRIO ESPECÍFICO (para perfil público)
    public function buscarPostsPorUsuario($usuarioId)
    {
        $sql = "
            SELECT 
                p.id AS post_id,
                p.conteudo,
                p.curtidas,
                p.data_criacao,
                u.id AS usuario_id,
                u.nome,
                u.username,
                u.foto AS foto_usuario
            FROM posts p
            INNER JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id = ?
            ORDER BY p.data_criacao DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}