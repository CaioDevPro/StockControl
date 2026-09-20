<?php
class Database
{
    private static ?PDO $conexao = null;

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $host   = 'localhost';
            $dbname = 'stockcontrol';
            $user   = 'root';
            $senha  = '';

            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

            try {
                self::$conexao = new PDO($dsn, $user, $senha, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Nunca mostrar $e->getMessage() na tela: ele expõe host,
                // nome do banco e às vezes o usuário. Vai para o log.
                error_log('Falha na conexão com o banco: ' . $e->getMessage());

                http_response_code(500);
                exit('Não foi possível conectar ao banco de dados. Verifique se o MySQL está ligado.');
            }
        }

        return self::$conexao;
    }
}
