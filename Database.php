<?php
class Database
{
    private static ?self $instance = null;
    private \mysqli $con;

    // NOTE: constructor is private and uses constants defined in init.php
    private function __construct()
    {
        $this->con = new \mysqli(
            DB_HOST,
            DB_USER,
            DB_PASSWORD,
            DB_NAME,
            DB_PORT
        );
        if ($this->con->connect_error) {
            throw new \RuntimeException(
                'MySQL connect error: ' . $this->con->connect_error
            );
        }
        // ensure UTF8 mb4 for full unicode support
        $this->con->set_charset('utf8mb4');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // returns the mysqli connection
    public function getConnection(): \mysqli
    {
        return $this->con;
    }

    // execute an INSERT, UPDATE, DELETE, or other non-select
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->prepareAndBind($sql, $params);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    // execute a SELECT and return all rows as associative arrays
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->prepareAndBind($sql, $params);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // prepare the statement and bind parameters
    private function prepareAndBind(string $sql, array $params): \mysqli_stmt
    {
        $stmt = $this->con->prepare($sql);
        if ($stmt === false) {
            throw new \RuntimeException(
                'MySQL prepare error: ' . $this->con->error
            );
        }
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
            foreach ($params as $i => $param) {
                if (strlen($param) > 255) {
                    // send large data in chunks
                    $stmt->send_long_data($i, $param);
                }
            }
        }
        return $stmt;
    }

    // close the connection
    public function close(): void
    {
        $this->con->close();
    }
}