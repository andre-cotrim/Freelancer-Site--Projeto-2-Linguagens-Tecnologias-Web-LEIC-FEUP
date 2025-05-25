<?php

declare(strict_types=1);

function drawAdminUsersTable(array $users, User $currentUser)
{ ?>
<input type="text" id="search-users" placeholder="Search users...">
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
                    <?php if ($user->type == 1 || $user->type==2 ): ?>
                        <a href="/pages/freelancerprofile.php?id=<?= $user->id ?>">
                            <?= $user->id ?>
                        <?php else: ?>
                            <a href="/pages/clientprofile.php?id=<?= $user->id ?>">
                            <?= $user->id ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user->type == 1 || $user->type==2 ): ?>
                        <a href="/pages/freelancerprofile.php?id=<?= $user->id ?>">
                            <?= htmlspecialchars($user->name) ?>
                        <?php else: ?>
                            <a href="/pages/clientprofile.php?id=<?= $user->id ?>">
                            <?= htmlspecialchars($user->name) ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user->type == 1 || $user->type==2 ): ?>
                        <a href="/pages/freelancerprofile.php?id=<?= $user->id ?>">
                            <?= htmlspecialchars($user->username) ?>
                        <?php else: ?>
                            <a href="/pages/clientprofile.php?id=<?= $user->id ?>">
                            <?= htmlspecialchars($user->username) ?>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($user->email) ?></td>
                <td>
                    <?php
                    switch ($user->type) {
                        case 2:
                            echo 'Admin';
                            break;
                        case 1:
                            echo 'Freelancer';
                            break;
                        default:
                            echo 'User';
                    }
                    ?>
                </td>
                <td>
                    <?php if ($user->type != 2): ?>
                        <form class="inline" method="post" onsubmit="return confirm('Tornar este utilizador admin?');">
                            <input type="hidden" name="user_id" value="<?= $user->id ?>">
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
                        <span>(You)</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } ?>

<?php
function drawAdminServicesTable(array $services)
{ ?>
<input type="text" id="search-services" placeholder="Search services...">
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
                <td><?= $service->id ?></td>
                <td>
                    <a href="/pages/service.php?id=<?= $service->id ?>">
                        <?= htmlspecialchars($service->description) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($service->categoryName ?? 'Sem categoria') ?></td>
                <td><?= $service->price ?> €</td>
                <td>
                    <a href="/pages/freelancerprofile.php?id=<?= $service->providerId ?>">
                        <?= htmlspecialchars($service->providerName) ?>
                    </a>
                </td>
                <td>
                    <form class="inline" method="post" onsubmit="return confirm('Tens a certeza que queres apagar este serviço?');">
                        <input type="hidden" name="service_id" value="<?= $service->id ?>">
                        <button type="submit" name="delete_service" class="delete-btn">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php }
?>

<?php
function drawAdminCategoriesTable(array $categories){ ?>
    <h2>Add category</h2>
    <form method="post" id="add-category">
        <input type="text" name="category" placeholder="New Category" maxlength="50" required>
        <button type="submit" name="add_category">Add</button>
    </form>
    <div class= "message"></div>
    <h3>Categories:</h3>
    <table id="categories-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
        <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat->id ?></td>
                <td><?= htmlspecialchars($cat->name) ?></td>
                <td>
                    <form method="post" class="inline" onsubmit="return confirm('Tens a certeza que queres apagar esta categoria?');">
                        <input type="hidden" name="category_id" value="<?= $cat->id ?>">
                        <button type="submit" name="delete_category" class="delete-btn">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php }
?>

<?php
function drawAdminLanguagesTable(array $languages)
{ ?>
    <h2>Add Language</h2>
    <form method="post" id="add-language">
        <input type="text" name="language" placeholder="New Language" maxlength="30" required>
        <button type="submit" name="add_language">Add</button>
    </form>
    <div class="message"></div>
    <h3>Languages:</h3>
    <table id="languages-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($languages as $lang): ?>
            <tr>
                <td><?= $lang->id ?></td>
                <td><?= htmlspecialchars($lang->name) ?></td>
                <td>
                    <form method="post" class="inline" onsubmit="return confirm('Are you sure you want to delete this language?');">
                        <input type="hidden" name="language_id" value="<?= $lang->id ?>">
                        <button type="submit" name="delete_language" class="delete-btn">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php }
?>

<?php
function drawAdminPanel(User $currentUser, array $users, array $services, array $categories, array $languages)
{ ?>

    <h1>Admin Panel</h1>

    <button class="accordion">Users</button>
    <div class="panel">
        <?php drawAdminUsersTable($users, $currentUser); ?>
    </div>

    <button class="accordion">Services</button>
    <div class="panel">
        <?php drawAdminServicesTable($services); ?>
    </div>

    <button class="accordion">Categories</button>
    <div class="panel">
        <?php drawAdminCategoriesTable($categories); ?>
    </div>

    <button class="accordion">Languages</button>
    <div class="panel">
        <?php drawAdminLanguagesTable($languages); ?>
    </div>

<?php }
?>