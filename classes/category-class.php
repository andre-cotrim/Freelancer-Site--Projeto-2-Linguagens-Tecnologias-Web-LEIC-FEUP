<?php

declare(strict_types=1);

class Category
{
  public int $id;
  public string $name;

  public function __construct(int $id, string $name)
  {
    $this->id = $id;
    $this->name = $name;
  }

  public static function getCategories(PDO $db): array
  {
    $stmt = $db->prepare('SELECT * FROM CATEGORY ORDER BY id ASC');
    $stmt->execute();
    $categories = array();

    while ($row = $stmt->fetch()) {
      $categories[] = new Category($row['id'], $row['name']);
    }

    return $categories;
  }

  public static function name(PDO $db, int $id): ?string
  {
    $stmt = $db->prepare('SELECT name FROM CATEGORY WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    return $row ? $row['name'] : null;
  }

  public static function addCategory(PDO $db, string $category): bool{
    if (strlen($category) > 50) {
      throw new InvalidArgumentException("Category name is too long. Maximum 50 characters allowed.");
    }
    $category = trim($category);
    $stmt = $db->prepare("INSERT INTO CATEGORY (name) VALUES (?)");
    return $stmt->execute([$category]);
  }

  public static function deleteCategory(PDO $db, int $categoryId): bool{
    $stmt = $db->prepare("DELETE FROM CATEGORY WHERE id = ?");
    return $stmt->execute([$categoryId]);
}
}
