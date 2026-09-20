<?php
declare(strict_types=1);

class User
{
    protected string $email;
    protected string $password;
    protected ?int $id;
    protected ?string $name;
    protected ?string $cpf;
    protected ?string $perfil;

    public function __construct(
        string $email,
        string $password,
        ?int $id = null,
        ?string $name = null,
        ?string $cpf = null,
        ?string $perfil = null
    ) {
        if ($email === '')    throw new InvalidArgumentException('Erro no requerimento: campo [EMAIL] inválido');
        if ($password === '') throw new InvalidArgumentException('Erro no requerimento: campo [SENHA] inválido');

        $this->id       = $id;
        $this->name     = $name;
        $this->cpf      = $cpf;
        $this->email    = $email;
        $this->perfil   = $perfil;
        $this->password = $password;
    }

    public function login_validate(): bool
    {
        $sql  = 'SELECT id, nome, cpf, email, senha, perfil FROM usuarios WHERE email = :email';
        $stmt = Database::getConexao()->prepare($sql);
        $stmt->execute([':email' => $this->email]);
        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($this->password, $usuario['senha'])) {
            return false;
        }

        // Se o hash guardado usa um algoritmo/custo antigo, regrava atualizado.
        if (password_needs_rehash($usuario['senha'], PASSWORD_DEFAULT)) {
            $novoHash = password_hash($this->password, PASSWORD_DEFAULT);
            $upd = Database::getConexao()->prepare('UPDATE usuarios SET senha = :senha WHERE id = :id');
            $upd->execute([':senha' => $novoHash, ':id' => (int) $usuario['id']]);
        }

        $this->id       = (int) $usuario['id'];
        $this->name     = $usuario['nome'];
        $this->cpf      = $usuario['cpf'];
        $this->email    = $usuario['email'];
        $this->perfil   = $usuario['perfil'];
        $this->password = 'none';

        // CORREÇÃO (session fixation): troca o ID da sessão no momento em que o
        // usuário passa de anônimo para autenticado. Um ID de sessão que tenha
        // sido plantado antes do login deixa de valer.
        session_regenerate_id(true);

        // Gera também um token CSRF novo para a sessão autenticada.
        unset($_SESSION['csrf_token']);

        $_SESSION['User'] = [
            'id'     => $this->id,
            'nome'   => $this->name,
            'email'  => $this->email,
            'perfil' => $this->perfil,
        ];

        return true;
    }

    // CREATE - Cadastra um novo usuário (RF01)
    public function cadastrar(string $nome, string $cpf): bool
    {
        $sql = "INSERT INTO usuarios (nome, cpf, email, senha, perfil)
                VALUES (:nome, :cpf, :email, :senha, 'user')";

        $senhaHash = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt = Database::getConexao()->prepare($sql);

        return $stmt->execute([
            ':nome'  => $nome,
            ':cpf'   => $cpf,
            ':email' => $this->email,
            ':senha' => $senhaHash,
        ]);
    }
}
