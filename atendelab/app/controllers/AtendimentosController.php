<?php

class AtendimentosController
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/../../config/database.php';
        $this->pdo = $pdo;
    }

    public function listar(): void
    {
        $sql = "
        SELECT
            a.id,
            p.nome AS pessoa,
            t.nome AS tipo,
            u.nome AS usuario,
            a.descricao,
            a.status,
            a.criado_em,
            a.data_atendimento,
            a.horario_atendimento,
            a.observacao_final
        FROM atendimentos a
        INNER JOIN pessoas p
            ON a.pessoa_id = p.id
        INNER JOIN tipos_atendimentos t
            ON a.tipo_atendimento_id = t.id
        INNER JOIN usuarios u
            ON a.usuario_id = u.id
        ORDER BY a.id DESC
        ";

        $stmt = $this->pdo->query($sql);

        echo json_encode(
            $stmt->fetchAll(PDO::FETCH_ASSOC),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }

    public function visualizar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $stmt = $this->pdo->prepare(
            "SELECT * FROM atendimentos WHERE id=:id"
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
        $sql = "
        INSERT INTO atendimentos
        (
            pessoa_id,
            tipo_atendimento_id,
            usuario_id,
            descricao,
            status,
            observacao_final,
            data_atendimento,
            horario_atendimento
        )
        VALUES
        (
            :pessoa_id,
            :tipo_id,
            :usuario_id,
            :descricao,
            :status,
            :observacao_final,
            :data_atendimento,
            :horario_atendimento
        )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':pessoa_id' => $_POST['pessoa_id'],
            ':tipo_id' => $_POST['tipo_atendimento_id'],
            ':usuario_id' => $_POST['usuario_id'],
            ':descricao' => $_POST['descricao'],
            ':status' => $_POST['status'],
            ':observacao_final' => $_POST['observacao_final'] ?? null,
            ':data_atendimento' => $_POST['data_atendimento'] ?? null,
            ':horario_atendimento' => $_POST['horario_atendimento'] ?? null
        ]);

        echo json_encode([
            'mensagem' => 'Atendimento criado com sucesso.'
        ]);
    }

    public function atualizarStatus(): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE atendimentos
             SET status=:status,
                 observacao_final=:obs,
                 data_atendimento=:data,
                 horario_atendimento=:horario
             WHERE id=:id"
        );

        $stmt->execute([
            ':id' => $_POST['id'],
            ':status' => $_POST['status'],
            ':obs' => $_POST['observacao_final'] ?? null,
            ':data' => $_POST['data_atendimento'] ?? null,
            ':horario' => $_POST['horario_atendimento'] ?? null
        ]);

        echo json_encode([
            'mensagem' => 'Status atualizado.'
        ]);
    }
}