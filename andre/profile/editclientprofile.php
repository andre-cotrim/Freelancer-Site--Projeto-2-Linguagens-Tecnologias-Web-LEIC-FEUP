<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Freelancer Profile</title>
    <link rel="stylesheet" href="editclientprofile.css">
</head>
<body>
    <div class="profile-container">
        <h1>Edit Freelancer Profile</h1>
        <form action="editfreelancerprofile.php?id=<?= htmlspecialchars($freelancerId) ?>" method="POST">
            <div class="profile-section">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($freelancer['name']) ?>" required>
            </div>
            
            <div class="profile-section">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($freelancer['username']) ?>" required>
            </div>

            <button type="submit" class="submit-button">Save Changes</button>
        </form>
    </div>
</body>
</html>

<!-- no php deixar ja os fields defenidos -->
<!-- mudar foto também -->