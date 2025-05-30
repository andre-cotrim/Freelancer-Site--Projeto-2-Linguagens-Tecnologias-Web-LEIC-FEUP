<?php

declare(strict_types=1);

require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../functions/encode.php');
?>

<?php function drawCategories(array $categories): void
{ ?>
  <ul class="category-list">
    <li>
      <form method="post" action="../../pages/index.php">
        <input type="hidden" name="category_id" value="0">
        <button type="submit" class="category-button">All </button>
      </form>
    </li>
    <?php foreach ($categories as $category): ?>
      <li>
        <form method="post" action="../../pages/index.php">
          <input type="hidden" name="category_id" value="<?= encode((string)$category->id) ?>">
          <button type="submit" class="category-button">
            <?= encode($category->name) ?>
          </button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
<?php } ?>