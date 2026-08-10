<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Ticket
 * Model untuk entity tickets. Berisi semua query CRUD ke tabel `tickets`.
 */
class Ticket
{
    private PDO $conn;
    private string $table = 'tickets';

    public const STATUSES = ['Open', 'In Progress', 'Closed'];
    public const CATEGORIES = ['Hardware', 'Software', 'Network', 'Others'];

    public ?int $id = null;
    public string $subject = '';
    public string $category = '';
    public string $description = '';
    public string $status = 'Open';
    public ?string $created_at = null;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAll(
        string $search = '',
        string $statusFilter = '',
        int $limit = 5,
        int $offset = 0,
        string $sortColumn = 'created_at',
        string $sortDirection = 'DESC'
    ): array {
        // Validate sort column to prevent SQL injection
        $allowedColumns = ['id', 'subject', 'category', 'status', 'created_at'];
        if (!in_array($sortColumn, $allowedColumns)) {
            $sortColumn = 'created_at';
        }

        // Validate sort direction
        $sortDirection = strtoupper($sortDirection) === 'ASC' ? 'ASC' : 'DESC';

        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND subject LIKE :search";
            $params[':search'] = "%{$search}%";
        }
        if ($statusFilter !== '') {
            $sql .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }

        $sql .= " ORDER BY {$sortColumn} {$sortDirection} LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    public function countAll(string $search = '', string $statusFilter = ''): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND subject LIKE :search";
            $params[':search'] = "%{$search}%";
        }
        if ($statusFilter !== '') {
            $sql .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int)$stmt->fetch()['total'];
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(): bool
    {
        $sql = "INSERT INTO {$this->table} (subject, category, description, status, created_at)
                VALUES (:subject, :category, :description, 'Open', NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':subject', $this->subject);
        $stmt->bindValue(':category', $this->category);
        $stmt->bindValue(':description', $this->description);

        return $stmt->execute();
    }

    public function update(): bool
    {
        $sql = "UPDATE {$this->table}
                SET subject = :subject, category = :category, description = :description, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':subject', $this->subject);
        $stmt->bindValue(':category', $this->category);
        $stmt->bindValue(':description', $this->description);
        $stmt->bindValue(':status', $this->status);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
