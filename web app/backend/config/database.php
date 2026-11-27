<?php
require_once __DIR__ . '/config.php';

class Database
{
    private static ?self $instance = null;
    private ?mysqli $connection = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::getInstance()->executeFetchAll($sql, $params);
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        return self::getInstance()->executeFetchOne($sql, $params);
    }

    public static function execute(string $sql, array $params = []): int
    {
        return self::getInstance()->executeStatement($sql, $params);
    }

    public static function lastInsertId(): int
    {
        return self::getInstance()->getLastInsertId();
    }

    public function __construct()
    {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT);

            if ($this->connection->connect_errno) {
                throw new RuntimeException('Database connection failed: ' . $this->connection->connect_error);
            }

            $this->connection->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            throw new RuntimeException('The database is currently unavailable.', 0, $e);
        }
    }

    public function getConnection(): mysqli
    {
        if ($this->connection instanceof mysqli) {
            return $this->connection;
        }

        throw new RuntimeException('The database connection has not been established.');
    }

    /**
     * Converts named placeholders such as :email into positional ? placeholders.
     */
    private function normalizeQuery(string $sql, array $params): array
    {
        if ($params === [] || array_is_list($params)) {
            return [$sql, $params];
        }

        $orderedParams = [];
        $normalizedSql = preg_replace_callback('/:(\w+)/', function (array $matches) use (&$orderedParams, $params): string {
            $placeholder = ':' . $matches[1];
            if (!array_key_exists($placeholder, $params)) {
                throw new InvalidArgumentException("Missing SQL parameter: {$placeholder}");
            }

            $orderedParams[] = $params[$placeholder];
            return '?';
        }, $sql);

        if ($normalizedSql === null) {
            throw new InvalidArgumentException('The SQL query could not be normalized.');
        }

        return [$normalizedSql, $orderedParams];
    }

    /**
     * Bind parameters dynamically to a prepared statement.
     */
    private function bindParams(mysqli_stmt $statement, array $params): void
    {
        if (empty($params)) {
            return;
        }

        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } elseif (is_string($param)) {
                $types .= 's';
            } else {
                $types .= 's';
            }
        }

        $statement->bind_param($types, ...$params);
    }

    private function executeFetchAll(string $sql, array $params = []): array
    {
        [$normalizedSql, $normalizedParams] = $this->normalizeQuery($sql, $params);
        $statement = $this->getConnection()->prepare($normalizedSql);
        $this->bindParams($statement, $normalizedParams);
        $statement->execute();

        $result = $statement->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);

        $statement->close();

        return $rows;
    }

    private function executeFetchOne(string $sql, array $params = []): ?array
    {
        [$normalizedSql, $normalizedParams] = $this->normalizeQuery($sql, $params);
        $statement = $this->getConnection()->prepare($normalizedSql);
        $this->bindParams($statement, $normalizedParams);
        $statement->execute();

        $result = $statement->get_result();
        $row = $result->fetch_assoc();

        $statement->close();

        return $row === null ? null : $row;
    }

    private function executeStatement(string $sql, array $params = []): int
    {
        [$normalizedSql, $normalizedParams] = $this->normalizeQuery($sql, $params);
        $statement = $this->getConnection()->prepare($normalizedSql);
        $this->bindParams($statement, $normalizedParams);
        $statement->execute();

        $affected = $statement->affected_rows;
        $statement->close();

        return $affected;
    }

    private function getLastInsertId(): int
    {
        return (int) $this->getConnection()->insert_id;
    }
}

// $obj = new Database();
// $sql = "SELECT * FROM users";


// $users = $obj->fetchAll($sql);
// echo "<pre>";
// var_dump($users); // Debugging line to check the fetched users
// echo "</pre>";

//Classes
//Inheritance
//Polymorphism
//Encapsulation
//Abstraction

