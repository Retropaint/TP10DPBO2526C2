<?php
// Provide shared, parameterized CRUD operations for database models.
class BaseModel
{
    protected PDO $db;
    protected string $table;
    protected array $columns;

    public function __construct(PDO $db, string $table, array $columns)
    {
        $this->db = $db;
        $this->table = $table;
        $this->columns = $columns;
    }

    public function all(): array
    {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $statement->execute([$id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public function create(array $data): void
    {
        $fields = implode(', ', $this->columns);
        $placeholders = implode(', ', array_fill(0, count($this->columns), '?'));
        $statement = $this->db->prepare(
            "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders})"
        );
        $statement->execute(array_map(fn($column) => $data[$column] ?? '', $this->columns));
    }

    public function update(int $id, array $data): void
    {
        $assignments = implode(', ', array_map(fn($column) => "{$column} = ?", $this->columns));
        $values = array_map(fn($column) => $data[$column] ?? '', $this->columns);
        $values[] = $id;

        $statement = $this->db->prepare("UPDATE {$this->table} SET {$assignments} WHERE id = ?");
        $statement->execute($values);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $statement->execute([$id]);
    }
}
