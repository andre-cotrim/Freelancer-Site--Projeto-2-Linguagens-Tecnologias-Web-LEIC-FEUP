<?php
session_start();

try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 15;
    $offset = ($page - 1) * $limit;

    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;


    $categoryStmt = $pdo->query("SELECT id, name FROM CATEGORY");
    $categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

    $where = [];
    $params = [];

    if ($search !== '') {
        $where[] = 'S.description LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    if ($categoryId > 0) {
        $where[] = 'S.category = :category';
        $params[':category'] = $categoryId;
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $countStmt = $pdo->prepare("
        SELECT COUNT(*) FROM SERVICE S
        $whereSQL
    ");
    $countStmt->execute($params);
    $totalServices = $countStmt->fetchColumn();
    $totalPages = ceil($totalServices / $limit);

    $serviceStmt = $pdo->prepare("
        SELECT S.id, S.description, S.price, S.images, U.name AS provider_name
        FROM SERVICE S
        JOIN USER U ON S.provider_id = U.id
        $whereSQL
        LIMIT :limit OFFSET :offset
    ");

    foreach ($params as $key => $val) {
        $serviceStmt->bindValue($key, $val);
    }
    $serviceStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $serviceStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $serviceStmt->execute();

    $services = $serviceStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}

$userIsLoggedIn = isset($_SESSION['user_id']); // usar futuramente para mostrar diferentes páginas principais
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Writerr / Search Results</title>
    <link rel="stylesheet" href="mainPage.css">
    <link rel="icon" type="image/png" href="../../images/Logo.png">
</head>
<body>
<div class="page-wrapper">

    <!-- Top Nav -->

    <header class="top-nav">
        <div class="logo-container">
            <img src="../../images/Logo.png" alt="Logo" class="logo">
        </div>
        <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Search" value="<?php echo htmlspecialchars($search); ?>">
            <?php if ($categoryId > 0): ?>
                <input type="hidden" name="category" value="<?php echo $categoryId; ?>">
            <?php endif; ?>
            <button type="submit" style="display: none;"></button> 
        </form>
        <div class="nav-links">
            <?php if ($userData): ?> <!-- Tirar/Por o '!' para fazer debuggin entre páginas -->
                <?php if ($userData['type'] != 1): ?>
                    <a href="#">Become a freelancer</a>
                <?php endif; ?>
                <a href="logout.php">Log out</a>
            <?php else: ?>
                <a href="#">Become a freelancer</a>
                <a href="#">Log in</a>
                <a href="#">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Categories -->

    <nav class="category-bar">
        <a href="mainPage.php">All</a>
        <?php foreach ($categories as $category): ?>
            <a href="?category=<?php echo $category['id']; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">
                <?php echo htmlspecialchars($category['name']); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Services -->

    <main>
        <h2 class="services-title">Services</h2>

        <?php if (empty($services)): ?>
            <div class="no-results">
                <h3>We couldn't find any services that match your search</h3>
                <p>Try another keyword to optimize your search.</p>
            </div>
        <?php else: ?>
        <section class="posts-grid">
            <?php foreach ($services as $service): ?>
                <div class="post-card">
                    <p><strong><?php echo htmlspecialchars($service['description']); ?></strong></p>
                    <p>By: <?php echo htmlspecialchars($service['provider_name']); ?></p>
                    <p>Price: $<?php echo htmlspecialchars($service['price']); ?></p>
                    <?php if (!empty($service['images'])): ?>
                        <img src="<?php echo htmlspecialchars($service['images']); ?>" alt="Service image">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Pagination -->            

        <div class="pagination">
            <?php
            $queryParams = $_GET;

            if ($page > 1) {
                $queryParams['page'] = $page - 1;
                echo '<a href="?' . http_build_query($queryParams) . '" class="pagination-button">Previous</a>';
            }

            echo '<span class="current-page">Page ' . $page . ' of ' . $totalPages . '</span>';

            if ($page < $totalPages) {
                $queryParams['page'] = $page + 1;
                echo '<a href="?' . http_build_query($queryParams) . '" class="pagination-button">Next</a>';
            }
            ?>
        </div>
        <?php endif; ?>       
    </main>

    <!-- Footer -->

    <footer class="site-footer">
        <div class="footer-logo-container">
            <img src="../../images/Logo.png" alt="Logo" class="footer-logo">
        </div>
        <div class="footer-center">@Viber</div>
        <div class="footer-right">Contact Information: viber@writter.easy</div>
    </footer>
</div>
</body>
</html>
