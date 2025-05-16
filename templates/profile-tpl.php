<?php
    declare(strict_types = 1);
    require_once(__DIR__ . '/../database/db-connection.php');
?>

<?php
function drawClientProfile(array $client): void { ?>
  <div class="profile-card">
    <a href="editclientprofile.php" class="edit-icon">✏️</a>
    <img src="<?= $client['profile_pic'] ?? 'default-profile.png' ?>" alt="">
    <h2 id="name" class="profile"><?= $client['name'] ?></h2>
    <h2 id="username" class="profile"><?= $client['username'] ?></h2>
    <h3>Location:</h3>
    <p id="location"><?= $client['location'] ?></p>
  </div>
<?php }
?>

<?php
function drawFreelancerProfile(array $freelancer): void { ?>
  <div class="profile-card">
    <a href="editfreelancerprofile.php" class="edit-icon">✏️</a>
    <img src="<?= $freelancer['profile_pic'] ?? 'default-profile.png' ?>" alt="">
    <h2 id="name" class="profile"><?= $freelancer['name'] ?></h2>
    <h2 id="username" class="profile"><?= $freelancer['username'] ?></h2>
    <label for="bio">Bio:</label>
    <div id="bio"><?= $freelancer['bio']?></div>
    <h2 id="location" class="profile">Location: <?= $freelancer['location'] ?></h2>
    <h2 id="timezone" class="profile">Online: <?= $freelancer['timezone'] ?></h2>
    <h2 id="rating" class="profile">Rating:
      <?php
      $rating = $freelancer['rating'] ?? 0;
      for ($i = 1; $i <= 5; $i++) {
        echo $i <= $rating ? '⭐' : '☆';
      }
      ?>
    </h2>
  </div>
<?php }
?>