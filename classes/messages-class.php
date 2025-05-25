<?php

declare(strict_types=1);

class Message
{
    public int $id;
    public int $sender_id;
    public int $receiver_id;
    public string $content;
    public ?string $file_path;
    public ?string $file_name;
    public string $date;
    public ?int $service_id = null;

    public function __construct(int $id, int $sender_id, int $receiver_id, string $content, ?string $file_path, ?string $file_name,  string $date, ?int $service_id = null)
    {
        $this->id = $id;
        $this->sender_id = $sender_id;
        $this->receiver_id = $receiver_id;
        $this->content = $content;
        $this->file_path = $file_path;
        $this->file_name = $file_name;
        $this->date = $date;
        $this->service_id = $service_id;
    }

    public static function getRecentContacts(PDO $db, int $user_id): array
    {
        $stmt = $db->prepare('
            SELECT DISTINCT u.id, u.username
            FROM USER u
            JOIN (
                SELECT receiver_id as contact_id FROM MESSAGE WHERE sender_id = ?
                UNION
                SELECT sender_id as contact_id FROM MESSAGE WHERE receiver_id = ?
            ) c ON u.id = c.contact_id
            ORDER BY (
                SELECT MAX(date) FROM MESSAGE 
                WHERE (sender_id = ? AND receiver_id = u.id) 
                   OR (sender_id = u.id AND receiver_id = ?)
            ) DESC
        ');
        $stmt->execute([$user_id, $user_id, $user_id, $user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getConversation(PDO $db, int $userId, int $contactId, int $limit = 100): array
    {
        $stmt = $db->prepare("
            SELECT * FROM message
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?)
            ORDER BY date DESC
            LIMIT ?
        ");
        $stmt->execute([$userId, $contactId, $contactId, $userId, $limit]);
        $rawResults = $stmt->fetchAll();
        $results = array_map(
            fn($row) =>
            new Message(
                (int)$row['id'],
                (int)$row['sender_id'],
                (int)$row['receiver_id'],
                $row['content'],
                $row['file_path'],
                $row['file_name'],
                $row['date'],
                $row['service_id']
            ),
            $rawResults
        );
        return $results;
    }

    public static function sendMessage(PDO $db, int $senderId, int $receiverId, string $content, ?string $fileName, ?string $filePath, ?int $serviceId): bool
    {
        if (strlen($content) > 200) {
            throw new InvalidArgumentException("Message content is too long. Maximum 200 characters allowed.");
        }
        $stmt = $db->prepare('INSERT INTO message (sender_id, receiver_id, content, file_path, file_name, date, service_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$senderId, $receiverId, $content, $filePath, $fileName, date('Y-m-d H:i:s'), $serviceId]);
    }
}
