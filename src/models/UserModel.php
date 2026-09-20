<?php
class UserModel {

    // READ - Lista todos os usuários (nunca traz o hash da senha)
    public function listarTodos(): array {
        $sql = "SELECT id, nome, cpf, email, perfil, dt_criacao FROM usuarios ORDER BY nome ASC";
        $stmt = Database::getConexao()->query($sql);
        return $stmt->fetchAll();
    }

    // UPDATE - Altera o perfil de um usuário (admin/user)
    public function atualizarPerfil(int $id, string $perfil): bool {
        $sql = "UPDATE usuarios SET perfil = :perfil WHERE id = :id";
        $stmt = Database::getConexao()->prepare($sql);
        return $stmt->execute([
            ':id'     => $id,
            ':perfil' => $perfil,
        ]);
    }

    // DELETE - Remove um usuário
    public function deletar(int $id): bool {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = Database::getConexao()->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}