<?php
    declare(strict_types = 1);

    require_once(__DIR__ . '/../../database/db-connection.php');
    require_once(__DIR__ . '/../classes/user-class.php');
    require_once(__DIR__ . '/../classes/category-class.php');
    require_once(__DIR__ . '/../templates/category-tpl.php');

    $db = getDatabase();

    // !!I think we should change this parameter to a session class with all the variables we in the sessions!!
    $userIsLoggedIn = isset($_SESSION['user_id']);
    if ($userIsLoggedIn) {
        $user = User::getUserById($db, $_SESSION['user_id']);
        $userIsFreelancer = $user->isFreelancer($db, $user->id);
        $userIsAdmin = $user->isAdmin($db, $user->id);
    }
?>

<?php function drawHeader(string $filename): void { 
    global $userIsLoggedIn;
    global $userIsFreelancer; 
    global $userIsAdmin;
    global $db;
?>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writter</title>
    <?php echo '<link rel="stylesheet" href="../../kiko/css/' . $filename . '.css">'; ?>
  </head>
  <body>
  <header>
    <link rel="stylesheet" href="../../kiko/css/header.css">
    <div class="main-header">
      <div class="logo-container">
      <a href="../../kiko/pages/index.php" class="logo-link">
        <img src="https://picsum.photos/100" alt="Logo" class="logo">
        <span class="logo-title">Writerr</span>
      </a>
      </div>
      <form method="get" action="../../kiko/pages/index.php" class="search-form">
        <input type="text" name="search" placeholder="Search" aria-label="Search" class="search-input">
        <button type="submit" class="search-button">🔍</button>
      </form>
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
    <div class="sub-header">
      <section aria-label="Category Filters">
        <?php drawCategories(Category::getCategories($db)); ?>
      </section>
    </div>
  </header>
<?php } ?>

<?php function drawGuestNav(): void { ?>
    <a href="../../andre/freelancer/freelancer.php">Becoma a Freelancer</a>
    <a href="../../andre/login/login.php">Log in</a>
    <a href="../../andre/register/register.php">Register</a>
<?php } ?>

<?php function drawUserNav(): void { ?>
    <a href="../../andre/freelancer/freelancer.php">Becoma a Freelancer</a>
    <a href="../../my-pages/my-orders-clients.php">My Orders</a>
    <a href="../../kiko/pages/messages.php">Messages</a>
    <a href="../../andre/profile/client.php">Profile</a>
    <a href="../../kiko/pages/logout.php">Log Out</a>
<?php } ?>

<?php function drawFreelancerNav(): void { ?>
    <a href="../../my-pages/my-orders-freelancers.php">My Orders</a>
    <a href="../../my-pages/my-services.php">My services</a>
    <a href="../../kiko/pages/messages.php">Messages</a>
    <a href="../../andre/profile/freelancerprofile.php">Profile</a>
    <a href="../../kiko/pages/logout.php">Log Out</a>
<?php } ?>

<?php function drawAdminNav(): void { ?>
    <a href="../../kiko/pages/requests.php">Freelancer Requests</a>
    <a href="../../my-pages/my-orders-clients.php">My Orders</a>
    <a href="../../kiko/pages/messages.php">Messages</a>
    <a href="../../andre/profile/client.php">Profile</a>
    <a href="../../kiko/pages/logout.php">Log Out</a>
<?php } ?>

<?php function drawFooter(): void { ?>
    </body>
    <link rel="stylesheet" href="../../kiko/css/footer.css">
    <footer class="site-footer">
        <div class="footer-logo-container">
            <img src="https://picsum.photos/100" alt="Logo" class="footer-logo">
        </div>
        <div class="footer-center">@Writerr</div>
        <div class="footer-right">Contact Information: writerr@is.easy</div>
    </footer>
<?php } ?>