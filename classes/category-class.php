<?php
declare(strict_types = 1);

class Category {
  public int $id;
  public string $name;

  public function __construct(int $id, string $name) {
    $this->id = $id;
    $this->name = $name;
  }

  public static function getCategories(PDO $db): array {
    $stmt = $db->query('SELECT * FROM CATEGORY ORDER BY name ASC');
    $categories = array();

    while ($row = $stmt->fetch()) {
      $categories[] = new Category($row['id'], $row['name']);
    }

    return $categories;
  }

  public static function name(PDO $db, int $id): ?string {
    $stmt = $db->prepare('SELECT name FROM CATEGORY WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    return $row ? $row['name'] : null;
  }
  
  public static function addCategory(string $category): string {
    $category = trim($category);
    if ($category === "") return "O nome da categoria não pode ser vazio.";
    $stmt = $db->prepare("INSERT INTO CATEGORY (name) VALUES (?)");
    try {
        $stmt->execute([$category]);
        return "Categoria adicionada!";
    } catch (PDOException $e) {
        return "There was an error, please try again.";
    }
}

  public static function arrayToCategories(array $categoriesArray): array {
    $categories = [];
    foreach ($categoriesArray as $catData) {
        $categories[] = new Category(
            (int)$catData['id'],
            (string)$catData['name']
        );
    }
    return $categories;
}

}
