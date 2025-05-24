<?php

declare(strict_types=1);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../templates/category-tpl.php');
require_once(__DIR__ . '/../classes/language-class.php');

$db = getDatabase();

// !!I think we should change this parameter to a session class with all the variables we in the sessions!!
$userIsLoggedIn = isset($_SESSION['user_id']);
if ($userIsLoggedIn) {
  $user = User::getUserById($db, $_SESSION['user_id']);
  $userIsFreelancer = $user->isFreelancer($db, $user->id);
  $userIsAdmin = $user->isAdmin($db, $user->id);
}
?>

<?php function drawHeader(string $filename, array $scripts = null, array $styles = null): void
{
  global $userIsLoggedIn;
  global $userIsFreelancer;
  global $userIsAdmin;
?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writter</title>
    <!-- WE NEED TO CHANGE THIS -->
    <link rel="stylesheet" href="../../css/header.css">
    <link rel="stylesheet" href="../../css/index.css">
    <link rel="stylesheet" href="../../css/footer.css">


    <?php if ($styles): ?>
    <?php foreach ($styles as $style): ?>
      <link rel="stylesheet" href="<?= '../css/' . trim($style) . '.css' ?>">
    <?php endforeach; ?>
    <?php endif; ?>

    <link rel="stylesheet" href="../../css/style.css">

    <?php if ($scripts): ?>
    <?php foreach ($scripts as $script): ?>
      <script src="<?= '../javascript/' . trim($script) . '.js' ?>" defer></script>
    <?php endforeach; ?>
    <?php endif; ?>

    <script src="../../javascript/search-filter-results.js" defer></script>
    <script src="../../javascript/interactive-filters.js" defer></script>

  </head>

  <body>
    <header>
      <div class="main-header">
        <div class="logo-container">
          <a href="../../pages/index.php" class="logo-link">
            <img src="../uploads/logo.jpg" alt="Logo" class="logo">
            <span class="logo-title">Writerr</span>
          </a>
        </div>
        <?php if (!($filename === 'login' || $filename === 'register')): ?>
          <form id="search-services" method="get" action="../../pages/index.php" class="search-form">
            <input type="text" name="search" placeholder="Search" aria-label="Search" class="search-input">
            <button type="submit" class="search-button">🔍</button>
          </form>
          <?php drawFilters() ?>
        <?php endif; ?>
        <nav>
          <div class="nav-buttons">
            <?php if ($userIsLoggedIn): ?>
              <?php if ($userIsFreelancer): drawFreelancerNav(); ?>
              <?php elseif ($userIsAdmin): drawAdminNav(); ?>
              <?php else: drawUserNav(); ?>
              <?php endif; ?>
            <?php else: drawGuestNav(); ?>
            <?php endif; ?>
          </div>
        </nav>
      </div>
    </header>
  <?php } ?>

  <?php function drawFilters(): void
  {
    global $db;
  ?>
    <!-- Filter Toggle Button -->
    <button type="button" class="filter-toggle-button">☰ Filters</button>
    <div class="filters-container" style="display: none;">
      <form id="filter-form" method="get" action="../../pages/index.php" class="filter-form">
        <div class="filter-buttons">
          <div class="filter-wrapper">
            <button type="button" class="filter-dropdown-btn" data-target="category-options">Categories</button>
            <div class="filter-options" id="category-options">
              <?php foreach (Category::getCategories($db) as $cat): ?>
                <label>
                  <input type="checkbox" name="category[]" value="<?= $cat->id ?>"
                    <?= in_array($cat->id, $_GET['category'] ?? []) ? 'checked' : '' ?>>
                  <?= htmlspecialchars($cat->name) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="filter-wrapper">
            <button type="button" class="filter-dropdown-btn" data-target="language-options">Languages</button>
            <div class="filter-options" id="language-options">
              <?php foreach (Language::getAllLanguages($db) as $lang): ?>
                <label>
                  <input type="checkbox" name="language[]" value="<?= $lang->id ?>"
                    <?= in_array($lang->id, $_GET['language'] ?? []) ? 'checked' : '' ?>>
                  <?= htmlspecialchars($lang->name) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="filter-wrapper">
            <button type="button" class="filter-dropdown-btn" data-target="orderby-options">Order By</button>
            <div class="filter-options" id="orderby-options">
              <label><input type="radio" name="orderBy" value="relevancy" checked> Relevancy</label>
              <label><input type="radio" name="orderBy" value="rating"> Rating</label>
              <label><input type="radio" name="orderBy" value="price"> Price</label>
            </div>
          </div>

          <div class="filter-wrapper">
            <button type="button" class="filter-dropdown-btn" data-target="direction-options">Direction</button>
            <div class="filter-options" id="direction-options">
              <label><input type="radio" name="orderDir" value="asc" > Ascending</label>
              <label><input type="radio" name="orderDir" value="desc" checked> Descending</label>
            </div>
          </div>
        </div>
        <button type="submit" class="apply-filters">Apply Filters</button>
        <button type="button" class="reset-filters">Reset Filters</button>
      </form>
    </div>
  <?php } ?>


  <?php function drawGuestNav(): void
  { ?>
    <a href="../pages/becomefreelancer.php">Become a Freelancer</a>
    <a href="../pages/login.php">Log in</a>
    <a href="../pages/register.php">Register</a>
  <?php } ?>

  <?php function drawUserNav(): void
  { ?>
    <a href="../pages/becomefreelancer.php">Become a Freelancer</a>
    <a href="../pages/my-orders-clients.php">My Orders</a>
    <a href="../pages/messages.php">Messages</a>
    <a href="../pages/clientprofile.php">Profile</a>
    <a href="../pages/logout.php">Log Out</a>
  <?php } ?>

  <?php function drawFreelancerNav(): void
  { ?>
    <a href="../pages/my-orders-freelancers.php">My Orders</a>
    <a href="../pages/my-services.php">My services</a>
    <a href="../pages/messages.php">Messages</a>
    <a href="../pages/freelancerprofile.php?id=<?= $_SESSION['user_id'] ?>">Profile</a>
    <a href="../pages/logout.php">Log Out</a>
  <?php } ?>

  <?php function drawAdminNav(): void
  { ?>
    <a href="../pages/admin-panel.php">Admin Panel</a>
    <a href="../pages/become-freelancer-request.php">Freelancer Requests</a>
    <a href="../pages/my-orders-clients.php">My Orders</a>
    <a href="../pages/messages.php">Messages</a>
    <a href="../pages/freelancerprofile.php?id=<?= $_SESSION['user_id']?>">Profile</a>
    <a href="../pages/logout.php">Log Out</a>
  <?php } ?>

  <?php function drawFooter(): void
  { ?>
  <footer class="site-footer">
    <div class="footer-logo-container">
      <img src="../uploads/logo.jpg" alt="Logo" class="footer-logo">
    </div>
    <div class="footer-center">@Writerr</div>
    <div class="footer-right">Contact Information: writerr@is.easy</div>
  </footer>
  </body>
  </html>
<?php } ?>