<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Freelancer Profile</title>
    <link rel="stylesheet" href="editfreelancerprofile.css">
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

            <div class="profile-section">
                <label for="bio">Bio:</label>
                <textarea id="bio" name="bio" rows="5" required><?= htmlspecialchars($freelancer['bio'] ?? '') ?></textarea>
            </div>
        
            <!-- falta  -->
<!-- ver isto melhor com php
            <div class="profile-section">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="<?= htmlspecialchars($freelancer['location'] ?? '') ?>" required>
            </div>

            <div class="profile-section">
                <label for="timezone">Timezone:</label>
                <input type="text" id="timezone" name="timezone" value="<?= htmlspecialchars($freelancer['timezone'] ?? '') ?>" required>
            </div> -->

            <button type="submit" class="submit-button">Save Changes</button>
        </form>
    </div>
</body>
</html>
<!-- no php deixar ja os fields defenidos -->
<!-- mudar foto também -->