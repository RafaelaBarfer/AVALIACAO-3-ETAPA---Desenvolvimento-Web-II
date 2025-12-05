<?php
require_once __DIR__ . '/../config/config.php';

class SeguidorModelo
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Pesquisar usuários por nome ou username, indicando se já sigo ou não
    public function pesquisarUsuarios($termo, $meuId)
    {
        $sql = "
            SELECT 
                u.id,
                u.nome,
                u.username,
                u.foto,
                CASE WHEN s.id IS NULL THEN 0 ELSE 1 END AS sigo
            FROM usuarios u
            LEFT JOIN seguidores s
                ON s.seguidor_id = ? AND s.seguido_id = u.id
            WHERE (u.nome LIKE CONCAT('%', ?, '%')
               OR u.username LIKE CONCAT('%', ?, '%'))
              AND u.id <> ?
            ORDER BY u.nome
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$meuId, $termo, $termo, $meuId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function seguir($meuId, $seguidoId)
    {
        $sql = "INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$meuId, $seguidoId]);
    }

    public function deixarDeSeguir($meuId, $seguidoId)
    {
        $sql = "DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$meuId, $seguidoId]);
    }

    public function jaSigo($meuId, $seguidoId)
    {
        $sql = "SELECT id FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$meuId, $seguidoId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // NOVO: listar todos que eu sigo (para exibir no feed)
    public function listarSeguindo($meuId)
    {
        $sql = "
            SELECT 
                u.id,
                u.nome,
                u.username,
                u.foto
            FROM seguidores s
            INNER JOIN usuarios u ON u.id = s.seguido_id
            WHERE s.seguidor_id = ?
            ORDER BY u.nome
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$meuId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}