<?php

declare(strict_types=1);

namespace Core;

/**
 * Abstract Base Model (PBO: Abstraksi, Enkapsulasi, Inheritance, Polimorfisme, Template Method).
 * Seluruh operasi CRUD dieksekusi langsung ke MySQL melalui PDO.
 */
abstract class Model
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Nama tabel MySQL. Harus diimplementasikan oleh subclass.
     */
    abstract protected function tableName(): string;

    /**
     * Kolom primary key default.
     */
    protected function primaryKey(): string
    {
        return 'id';
    }

    /**
     * Pengurutan default saat query all().
     */
    protected function defaultOrderBy(): string
    {
        return $this->primaryKey() . ' DESC';
    }

    /**
     * Mapping baris dari MySQL ke struktur array aplikasi (Template Method).
     */
    protected function mapFromDb(array $row): array
    {
        return $row;
    }

    /**
     * Mapping data aplikasi ke kolom MySQL (Template Method).
     */
    protected function mapToDb(array $data): array
    {
        return $data;
    }

    /**
     * Validasi atribut entity sebelum disimpan.
     *
     * @return array<string, string> Daftar error (field => pesan)
     */
    public function validate(array $data): array
    {
        return [];
    }

    public function all(): array
    {
        $table = $this->tableName();
        $order = $this->defaultOrderBy();
        $rows = $this->db->fetchAll("SELECT * FROM `{$table}` ORDER BY {$order}");
        return array_map([$this, 'mapFromDb'], $rows);
    }

    public function find(string $id): ?array
    {
        $table = $this->tableName();
        $pk = $this->primaryKey();
        $row = $this->db->fetchOne("SELECT * FROM `{$table}` WHERE `{$pk}` = :id LIMIT 1", ['id' => $id]);
        return $row ? $this->mapFromDb($row) : null;
    }

    public function where(callable $predicate): array
    {
        return array_values(array_filter($this->all(), $predicate));
    }

    public function count(): int
    {
        $table = $this->tableName();
        $row = $this->db->fetchOne("SELECT COUNT(*) AS cnt FROM `{$table}`");
        return (int) ($row['cnt'] ?? 0);
    }

    public function create(array $item): array
    {
        $table = $this->tableName();
        $mapped = $this->mapToDb($item);

        $columns = array_keys($mapped);
        $colSql = implode(', ', array_map(fn(string $c) => "`{$c}`", $columns));
        $paramSql = implode(', ', array_map(fn(string $c) => ":{$c}", $columns));

        $this->db->execute("INSERT INTO `{$table}` ({$colSql}) VALUES ({$paramSql})", $mapped);

        $pk = $this->primaryKey();
        $id = (string) ($mapped[$pk] ?? $this->db->lastInsertId());
        return $this->find($id) ?? $item;
    }

    public function update(string $id, array $attributes): ?array
    {
        $table = $this->tableName();
        $pk = $this->primaryKey();
        $mapped = $this->mapToDb($attributes);
        unset($mapped[$pk]);

        if (empty($mapped)) {
            return $this->find($id);
        }

        $setSql = implode(', ', array_map(fn(string $c) => "`{$c}` = :{$c}", array_keys($mapped)));
        $mapped['__pk_id'] = $id;

        $this->db->execute("UPDATE `{$table}` SET {$setSql} WHERE `{$pk}` = :__pk_id", $mapped);
        return $this->find($id);
    }

    public function delete(string $id): bool
    {
        $table = $this->tableName();
        $pk = $this->primaryKey();
        return $this->db->execute("DELETE FROM `{$table}` WHERE `{$pk}` = :id", ['id' => $id]) > 0;
    }
}
