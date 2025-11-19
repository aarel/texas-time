<?php

declare(strict_types=1);

require_once __DIR__ . '/../db.php';

class Appointment
{
    public static function all(string $owner): array
    {
        $sql = 'SELECT * FROM appointments WHERE owner = :owner ORDER BY start_at ASC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->bindValue(':owner', $owner);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function upcoming(int $limit = 5, string $owner = ''): array
    {
        $sql = 'SELECT * FROM appointments WHERE owner = :owner AND datetime(start_at) >= datetime("now") ORDER BY start_at ASC LIMIT :limit';
        $stmt = Database::connection()->prepare($sql);
        $stmt->bindValue(':owner', $owner);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function between(?string $start = null, ?string $end = null, string $owner = ''): array
    {
        $conditions = ['owner = :owner'];
        $params = [':owner' => $owner];

        if ($start) {
            $conditions[] = 'datetime(start_at) >= datetime(:start)';
            $params[':start'] = $start;
        }

        if ($end) {
            $conditions[] = 'datetime(end_at) <= datetime(:end)';
            $params[':end'] = $end;
        }

        $where = 'WHERE ' . implode(' AND ', $conditions);
        $sql = "SELECT * FROM appointments $where ORDER BY start_at ASC";

        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $sql = 'INSERT INTO appointments (title, client_name, location, start_at, end_at, notes, owner) VALUES (:title, :client_name, :location, :start_at, :end_at, :notes, :owner)';
        $stmt = Database::connection()->prepare($sql);

        $stmt->execute([
            ':title' => $data['title'],
            ':client_name' => $data['client_name'],
            ':location' => $data['location'] ?? '',
            ':start_at' => $data['start_at'],
            ':end_at' => $data['end_at'],
            ':notes' => $data['notes'] ?? null,
            ':owner' => $data['owner'] ?? 'system',
        ]);

        return (int) Database::connection()->lastInsertId();
    }
}
