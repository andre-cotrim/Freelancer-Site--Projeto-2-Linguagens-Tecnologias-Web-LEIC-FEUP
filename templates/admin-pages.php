<?php 
declare(strict_types = 1); 

function drawAdminUsersTable(array $users, User $currentUser) { ?>
    <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Search for user..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit">Search</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Type</th>
            <th>Admin Action</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td>
                <?php if ($user->type == 1):?>
                    <a href="/pages/freelancerprofile.php?id=<?= $service->providerId ?>">
                    <?= $user->id ?>
                    </a>
                <?php else: ?>
                    <?= $user->id ?>
                <?php endif; ?>
            <td><?= $user->name ?></td>
            <td><?= $user->username ?></td>
            <td><?= $user->email ?></td>
            <td>
                <?php
                    switch ($user->type) {
                        case 2: echo 'Admin'; break;
                        case 1: echo 'Freelancer'; break;
                        default: echo 'User';
                    }
                ?>
            </td>
            <td>
                <?php if ($user->type != 2): ?>
                    <form class="inline" method="post" onsubmit="return confirm('Tornar este utilizador admin?');">
                        <input type="hidden" name="user_id" value="<?= $user->id?>">
                        <button type="submit" name="make_admin">Make Admin</button>
                    </form>
                <?php else: ?>
                    <span> Is Admin</span>
                <?php endif; ?>
                <?php if ($user->id != $currentUser->id): ?>
                    <form class="inline" method="post" onsubmit="return confirm('Tens a certeza que queres apagar este utilizador?');">
                        <input type="hidden" name="user_id" value="<?= $user->id ?>">
                        <button type="submit" name="delete_user" class="delete-btn">Delete</button>
                    </form>
                <?php else: ?>
                    <span style="color:gray;">(You)</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php } ?>

<?php
function drawAdminServicesTable(array $services, string $search = '') { ?>
    <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Search for user or category..." value="<?= $search ?>">
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Description</th>
            <th>Category</th>
            <th>Price</th>
            <th>Provider</th>
            <th>Action</th>
        </tr>
        <?php foreach ($services as $service): ?>
        <tr>
            <td><?= $service->id?></td>
            <td>
                <a href="/pages/service.php?id=<?= $service->id ?>">
                    <?= $service->description ?>
                </a>
            </td>
            <td><?= $service->categoryName ?? 'Sem categoria' ?></td>
            <td><?= $service->price ?> €</td>
            <td>
                <a href="/pages/freelancerprofile.php?id=<?= $service->providerId ?>">
                    <?= $service->providerName ?>
                </a>
            </td>
            <td>
                <form class="inline" method="post" onsubmit="return confirm('Tens a certeza que queres apagar este serviço?');">
                    <input type="hidden" name="service_id" value="<?= $service->id?>">
                    <button type="submit" name="delete_service" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php }
?>

<?php
function drawAdminCategoriesTable(array $categories, string $addCategoryMsg = '') { ?>
    <h2>Add category</h2>
    <?php if ($addCategoryMsg): ?>
        <div style="color: green;"><?= $addCategoryMsg ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="category" placeholder="New Category" required>
        <button type="submit" name="add_category">Add</button>
    </form>
    <h3>Categories:</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat->id ?></td>
                <td><?= $cat->name ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php }
?>
<?php
function drawAdminLanguagesTable(array $languages) { ?>
        <h2>Add Language</h2>
    <?php if ($addLanguageMsg): ?>
        <div style="color: green;"><?= $addLanguageMsg ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="language" placeholder="New Language" required>
        <button type="submit" name="add_language">Add</button>
    </form>
    <h3>Languages:</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>
        <?php foreach ($languagesArray as $lang): ?>
            <tr>
                <td><?= htmlspecialchars($lang['id']) ?></td>
                <td><?= htmlspecialchars($lang['name']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php }
?>