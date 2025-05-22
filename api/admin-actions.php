<?php
function handleAdminActions(PDO $db): string {
    $addCategoryMsg = '';

    if (isset($_POST['make_admin'])) {
        $user = (int)$_POST['user_id'];
        User::makeAdmin($db, $user);
    }
    if (isset($_POST['delete_user'])) {
        $user = (int)$_POST['user_id'];
        User::deleteUser($db, $user);
    }
    if (isset($_POST['delete_service'])) {
        $serviceId = (int)$_POST['service_id'];
        Service::deleteService($db, $serviceId);
    }
    if (isset($_POST['add_category'])) {
        $category = trim($_POST['category']);
        $addCategoryMsg = Category::addCategory($db, $category);
    }

    return $addCategoryMsg;
}

function handleAddLanguage(PDO $db): string {
    if (isset($_POST['add_language'])) {
        $language = trim($_POST['language']);
        if ($language !== '') {
            $stmt = $db->prepare("INSERT OR IGNORE INTO LANGUAGE (name) VALUES (?)");
            if ($stmt->execute([$language])) {
                return "Linguagem adicionada!";
            } else {
                return "Erro ao adicionar linguagem.";
            }
        }
    }
    return '';
}
?>