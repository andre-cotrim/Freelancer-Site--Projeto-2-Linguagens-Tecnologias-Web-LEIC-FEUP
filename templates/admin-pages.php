<?php 
declare(strict_types = 1); 

function drawAdminUsersTable(array $users, User $currentUser) { ?>
    <h1>Painel de Administração</h1>
    <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Pesquisar utilizador..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit">Pesquisar</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Username</th>
            <th>Email</th>
            <th>Tipo</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user->id ?></td>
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
                        <button type="submit" name="make_admin">Tornar Admin</button>
                    </form>
                <?php else: ?>
                    <span>Já é admin</span>
                <?php endif; ?>
                <?php if ($user->id != $currentUser->id): ?>
                    <form class="inline" method="post" onsubmit="return confirm('Tens a certeza que queres apagar este utilizador?');">
                        <input type="hidden" name="user_id" value="<?= $user->id ?>">
                        <button type="submit" name="delete_user" class="delete-btn">Apagar</button>
                    </form>
                <?php else: ?>
                    <span style="color:gray;">(Tu)</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php } ?>

<?php
function drawAdminServicesTable(array $services, array $categories, string $addCategoryMsg = '', string $search = '') { ?>
    <h1>Administração de Serviços</h1>

    <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Pesquisar serviço, user ou categoria..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Pesquisar</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Provider</th>
            <th>Ações</th>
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
            <td><?= $service->providerName ?></td>
            <td>
                <form class="inline" method="post" onsubmit="return confirm('Tens a certeza que queres apagar este serviço?');">
                    <input type="hidden" name="service_id" value="<?= $service->id?>">
                    <button type="submit" name="delete_service" class="delete-btn">Apagar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="add-category">
    <h2>Adicionar Categoria</h2>
    <?php if ($addCategoryMsg): ?>
        <div style="color: green;"><?= $addCategoryMsg ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="category" placeholder="Nova categoria" required>
        <button type="submit" name="add_category">Adicionar</button>
    </form>
    <h3>Categorias:</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
        </tr>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat->id ?></td>
                <td><?= $cat->name ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php }
?>
