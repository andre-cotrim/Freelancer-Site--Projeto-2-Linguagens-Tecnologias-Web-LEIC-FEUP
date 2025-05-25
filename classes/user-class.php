<?php

declare(strict_types=1);

class User
{
  public int $id;
  public string $name;
  public string $username;
  public string $email;
  public string $passwordHash;
  public int $type;
  public ?string $motivation;
  public string $profilePic;
  public string $bio;
  public string $location;
  public string $timezone;
  public int $rating;

  public function __construct(
    int $id,
    string $name,
    string $username,
    string $email,
    string $passwordHash,
    int $type,
    ?string $motivation,
    string $profilePic,
    string $bio,
    string $location,
    string $timezone,
    int $rating
  ) {
    $this->id = $id;
    $this->name = $name;
    $this->username = $username;
    $this->email = $email;
    $this->passwordHash = $passwordHash;
    $this->type = $type;
    $this->motivation = $motivation;
    $this->profilePic = $profilePic;
    $this->bio = $bio;
    $this->location = $location;
    $this->timezone = $timezone;
    $this->rating = $rating;
  }

  public static function getUserById(PDO $db, int $id): ?User
  {
    $stmt = $db->prepare('SELECT * FROM USER WHERE id = ?');
    $stmt->execute([$id]);

    $user = $stmt->fetch();
    if (!$user) return null;

    return new User(
      $user['id'],
      $user['name'],
      $user['username'],
      $user['email'],
      $user['password_hash'],
      $user['type'],
      $user['motivation'],
      $user['profile_pic'],
      $user['bio'],
      $user['location'],
      $user['timezone'],
      (int)$user['rating']
    );
  }

  public static function getUserByCredentials(PDO $db, string $username, string $password): ?User
  {
    $stmt = $db->prepare('SELECT * FROM USER WHERE username = ? AND password_hash = ?');
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]); // Using password_hash() instead of sha1() for now (could change it in the future)

    $user = $stmt->fetch();
    if (!$user) return null;

    return new User(
      $user['id'],
      $user['name'],
      $user['username'],
      $user['email'],
      $user['password_hash'],
      $user['type'],
      $user['motivation'],
      $user['profile_pic'],
      $user['bio'],
      $user['location'],
      $user['timezone'],
      (int)$user['rating']
    );
  }

  public static function name(PDO $db, int $providerId): ?string
  {
    $stmt = $db->prepare('SELECT name FROM USER WHERE id = ?');
    $stmt->execute([$providerId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ? $user['name'] : null;
  }

  public static function isAdmin(PDO $db, int $userId): bool
  {
    $stmt = $db->prepare('SELECT type FROM USER WHERE id = ?');
    $stmt->execute([$userId]);

    $user = $stmt->fetch();
    if (!$user) return false;

    return $user['type'] === 2;
  }

  public static function isFreelancer(PDO $db, int $userId): bool
  {
    $stmt = $db->prepare('SELECT type FROM USER WHERE id = ?');
    $stmt->execute([$userId]);

    $user = $stmt->fetch();
    if (!$user) return false;

    return $user['type'] === 1;
  }

  public function save(PDO $db): bool
  {
    if (strlen($this->name) > 100) {
      throw new InvalidArgumentException("Name is too long. Maximum 100 characters allowed.");
    }
    if (strlen($this->username) > 20) {
      throw new InvalidArgumentException("Username is too long. Maximum 20 characters allowed.");
    }
    if (strlen($this->email) > 254) {
      throw new InvalidArgumentException("Email is too long. Maximum 254 characters allowed.");
    }
    if (strlen($this->bio) > 500) {
      throw new InvalidArgumentException("Bio is too long. Maximum 500 characters allowed.");
    }
    try {
      $stmt = $db->prepare('
            UPDATE USER
            SET name = ?, username = ?, email = ?, password_hash = ?, type = ?, motivation = ?, 
                profile_pic = ?, bio = ?, location = ?, timezone = ?, rating = ?
            WHERE id = ?
          ');

      $success = $stmt->execute([
        $this->name,
        $this->username,
        $this->email,
        $this->passwordHash,
        $this->type,
        $this->motivation,
        $this->profilePic,
        $this->bio,
        $this->location,
        $this->timezone,
        $this->rating,
        $this->id
      ]);

      return $success;
    } catch (PDOException $e) {
      // Optionally log $e->getMessage()
      return false;
    }
  }

  public function isAnAdmin(): bool
  {
    return $this->type === 2;
  }
  public function isAFreelancer(): bool
  {
    return $this->type === 1;
  }

  public static function hasMotivation(PDO $db, int $userId): bool
{
    $stmt = $db->prepare("SELECT motivation FROM USER WHERE id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Considera "set" se não for null e não for string vazia
    return isset($result['motivation']) && trim($result['motivation']) !== '';
}

  public static function updateMotivation(PDO $db, int $userId, string $motivation): void
  {
    $stmt = $db->prepare("UPDATE USER SET motivation = :motivation WHERE id = :id");
    $stmt->bindParam(':motivation', $motivation, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
  }

  public static function createUser(PDO $db, string $name, string $username, string $email, string $passwordHash, int $type = 0, ?string $motivation = null, string $profilePic = '../uploads/default_profile_pic.jpg', string $bio = '', string $location = 'Not specified', string $timezone = 'Not specified', int $rating = 0): void
  {
    $stmt = $db->prepare('
          INSERT INTO USER (name, username, email, password_hash, type, motivation, profile_pic, bio, location, timezone, rating)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
      ');
    $stmt->execute([
      $name,
      $username,
      $email,
      $passwordHash,
      $type,
      $motivation,
      $profilePic,
      $bio,
      $location,
      $timezone,
      $rating
    ]);
  }

  public static function deleteUser(PDO $db, int $userId) : bool
  {
    $stmt = $db->prepare("DELETE FROM USER WHERE id = ?");
    return $stmt->execute([$userId]);
  }

  public static function makeAdmin(PDO $db, int $userId) : bool{
    $stmt = $db->prepare("UPDATE USER SET type = 2 WHERE id = ?");
    return $stmt->execute([$userId]);
  }

  public static function getAllUsers(PDO $db): array
  {
    $stmt = $db->prepare('SELECT * FROM USER');
    $stmt->execute();
    $usersArray = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $users = [];
    foreach ($usersArray as $user) {
      $users[] = new User(
        $user['id'],
        $user['name'],
        $user['username'],
        $user['email'],
        $user['password_hash'],
        $user['type'],
        $user['motivation'],
        $user['profile_pic'],
        $user['bio'],
        $user['location'],
        $user['timezone'],
        (int)$user['rating']
      );
    }
    return $users;
  }

  public static function calculateUserRating(PDO $db, int $userId): float
  {
      // 1. Buscar todos os serviços do user
      $stmt = $db->prepare('SELECT id FROM SERVICE WHERE provider_id = ?');
      $stmt->execute([$userId]);
      $serviceIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

      if (empty($serviceIds)) {
          // Atualiza rating para 0 se não houver serviços
          $stmt = $db->prepare('UPDATE USER SET rating = ? WHERE id = ?');
          $stmt->execute([0, $userId]);
          return 0.0;
      }

      $total = 0.0;
      $count = 0;

      // 2. Para cada serviço, buscar o rating médio
      foreach ($serviceIds as $serviceId) {
          $avg = Review::getAverageRating($db, (int)$serviceId);
          if ($avg > 0) {
              $total += $avg;
              $count++;
          }
      }

      // 3. Calcular a média dos ratings dos serviços
      $rating = $count > 0 ? round($total / $count, 2) : 0.0;

      // 4. Atualizar o campo rating do user
      $stmt = $db->prepare('UPDATE USER SET rating = ? WHERE id = ?');
      $stmt->execute([$rating, $userId]);

      return $rating;
  }

  public static function updateFreelancerProfile(PDO $db, int $userId, string $name, string $username, string $bio, string $location, string $email, string $timezone): array{
    $error = [];

    // Verificar se o novo username já existe na base de dados (exceto o próprio user)
    $stmt = $db->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $db->prepare("SELECT id FROM USER WHERE email = :email AND id != :id");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingEmail = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingEmail) {
        $error[] = "Error: O email is already used. Please choose another one.";
    }
    if ($existingUser) {
        $error[] = "Error: The username is already taken. Please choose another one.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Error: The email is not in a valid format.";
    }

    
    if (empty($error)) {
    $stmt = $db->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location, email = :email, timezone = :timezone WHERE id = :id");
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
    $stmt->bindParam(':location', $location, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':timezone', $timezone, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
}

    return $error;
}

public static function updateClientProfile(PDO $db, int $userId, string $name, string $username, string $bio, string $location, string $email, string $timezone): array {
    $error = [];

    // Verificar se o novo username já existe na base de dados (exceto o próprio user)
    $stmt = $db->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $db->prepare("SELECT id FROM USER WHERE email = :email AND id != :id");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingEmail = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingEmail) {
        $error[] = "Error: O email is already used. Please choose another one.";
    }

    if ($existingUser) {
        $error[] = "Error: The username is already taken. Please choose another one.";
    }
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Error: The email is not in a valid format.";
    }

    if (empty($error)) {
    $stmt = $db->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location, email = :email, timezone = :timezone WHERE id = :id");
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
    $stmt->bindParam(':location', $location, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':timezone', $timezone, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
}
    return $error;
  }
}
