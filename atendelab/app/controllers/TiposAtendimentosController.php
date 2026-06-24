<?php

class TiposAtendimentosController
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/../../config/database.php';
        $this->pdo = $pdo;
    }

    public function listar(): void
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM tipos_atendimentos ORDER BY id DESC"
        );

        echo json_encode(
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function buscarPorId(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $stmt = $this->pdo->prepare(
            "SELECT * FROM tipos_atendimentos WHERE id=:id"
        );

        $stmt->execute([
            ':id' => $id
        ]);

        echo json_encode(
            $stmt->fetch(PDO::FETCH_ASSOC)
        );
    }

    public function criar(): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tipos_atendimentos
            (nome,descricao_atendimentos,status)
            VALUES
            (:nome,:descricao_atendimentos,:status)"
        );

        $stmt->execute([
            ':nome' => $_POST['nome'],
            ':descricao_atendimentos' => $_POST['descricao_atendimentos'],
            ':status' => $_POST['status']
        ]);

        echo json_encode([
            'mensagem' => 'Tipo criado com sucesso.'
        ]);
    }

    public function atualizar(): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE tipos_atendimentos
            SET nome=:nome,
                descricao_atendimentos=:descricao_atendimentos,
                status=:status
            WHERE id=:id"
        );

        $stmt->execute([
            ':id' => $_POST['id'],
            ':nome' => $_POST['nome'],
            ':descricao_atendimentos' => $_POST['descricao_atendimentos'],
            ':status' => $_POST['status']
        ]);

        echo json_encode([
            'mensagem' => 'Tipo atualizado com sucesso.'
        ]);
    }

    public function excluir(): void
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM tipos_atendimentos
             WHERE id=:id"
        );

        $stmt->execute([
            ':id' => $_POST['id']
        ]);

        echo json_encode([
            'mensagem' => 'Tipo excluído com sucesso.'
        ]);
    }
}