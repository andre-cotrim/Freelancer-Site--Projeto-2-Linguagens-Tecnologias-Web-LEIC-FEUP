<?php

declare(strict_types=1);

class Language
{
    public int $id;
    public string $name;

    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function name(PDO $db, int $id): ?string
    {
        $stmt = $db->prepare('SELECT name FROM LANGUAGE WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? $row['name'] : null;
    }

    public static function getServiceLanguagesIds(PDO $db, int $serviceId): array
    {
        $stmtServiceLanguages = $db->prepare("SELECT language_id FROM SERVICE_LANGUAGE WHERE service_id = :service_id");
        $stmtServiceLanguages->bindParam(':service_id', $serviceId, PDO::PARAM_INT);
        $stmtServiceLanguages->execute();
        return $stmtServiceLanguages->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getAllLanguages(PDO $db): array
    {
        $stmt = $db->prepare('SELECT id, name FROM LANGUAGE');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all rows as associative arrays
        $languages = [];
        foreach ($rows as $row) {
            $languages[] = new Language((int)$row['id'], $row['name']);
        }
        return $languages;
    }
}
