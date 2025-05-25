<?php

declare(strict_types=1);
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../functions/image-handler.php');

?>

<!--timezone? -->
<?php
function drawClientProfile(User $client, ?User $currentUser = null): void { 
  $image = getImagePath($client->profilePic);
?>
  <div class="profile-card">
    <?php if ($currentUser && $currentUser->id === $client->id): ?>
      <a id="edit" href="editclientprofile.php" class="edit-icon" title="Editar perfil">✏️</a>
    <?php endif; ?>

    <div class="profile-image">
      <img src="<?=$image?>">
    </div>

    <div class="tabs">
      <button class="tab-btn active" onclick="showTab('profile')">Profile</button>
      <button class="tab-btn" onclick="showTab('details')">Details</button>
    </div>

    <div id="profile" class="tab-content active">
      <h2 class="profile-name"><?= htmlspecialchars($client->name) ?></h2>
      <h3 class="profile-username">@<?= htmlspecialchars($client->username) ?></h3>
      <h4>Bio:</h4>
      <p class="bio"><?= htmlspecialchars($client->bio) ?></p>
    </div>

    <div id="details" class="tab-content">
      <h4>Location:</h4>
      <p id="location"><?= htmlspecialchars($client->location) ?></p>

      <h4>Timezone:</h4>
      <p><?= htmlspecialchars($client->timezone) ?></p>

      <h4>Type of account:</h4>
      <p id="type">
        <?php
        switch ($client->type) {
          case 0:
            echo "User";
            break;
          case 1:
            echo "Freelancer";
            break;
          case 2:
            echo "Admin";
            break;
          default:
            echo "Desconhecido";
        }
        ?>
      </p>
    </div>
  </div>
<?php }
?>

<?php
function drawFreelancerProfile(User $freelancer, array $services = [], ?User $currentUser = null): void { 
  $image = getImagePath($freelancer->profilePic);
?>
  <div class="profile-card">
    <?php if ($currentUser && $currentUser->id === $freelancer->id): ?>
      <a id="edit" href="editfreelancerprofile.php" class="edit-icon" title="Editar perfil">✏️</a>
    <?php endif; ?>
    <div class="profile-image">
      <img src="<?=$image?>">
    </div>

    <div class="tabs">
      <button class="tab-btn active" onclick="showTab('profile')">Profile</button>
      <button class="tab-btn" onclick="showTab('details')">Details</button>
      <button class="tab-btn" onclick="showTab('services')">Services</button>
    </div>

    <div id="profile" class="tab-content active">
      <h2 class="profile-name"><?= htmlspecialchars($freelancer->name) ?></h2>
      <h3 class="profile-username">@<?= htmlspecialchars($freelancer->username) ?></h3>
      <h4>Bio:</h4>
      <p id="bio"><?= htmlspecialchars($freelancer->bio) ?></p>
    </div>

    <div id="details" class="tab-content">
      <h4>Location:</h4>
      <p><?= htmlspecialchars($freelancer->location) ?></p>

      <h4>Timezone:</h4>
      <p><?= htmlspecialchars($freelancer->timezone) ?></p>

      <h4>Rating:</h4>
      <p>
        <?php
        $rating = $freelancer->rating ?? 0;
        for ($i = 1; $i <= 5; $i++) {
          echo $i <= $rating ? '⭐' : '☆';
        }
        ?>
      </p>

      <h4>Type of account:</h4>
      <p>
        <?php
        switch ($freelancer->type) {
          case 0:
            echo "User";
            break;
          case 1:
            echo "Freelancer";
            break;
          case 2:
            echo "Admin";
            break;
          default:
            echo "Desconhecido";
        }
        ?>
      </p>
    </div>

    <div id="services" class="tab-content">
      <?php if (empty($services)): ?>
        <p>No Services</p>
      <?php else: ?>
        <ul class="services-grid">
          <?php foreach ($services as $service): ?>
            <li class="service-card-profile">
    <a href="/pages/service.php?id=<?= $service->id ?>">
      <img 
        src="<?= htmlspecialchars($service->imagePath ?? '/uploads/default_service_pic.jpg') ?>" 
        alt="Service image">
      <?= htmlspecialchars($service->description) ?>
    </a>
    <p class="price"><?= $service->price ?>€</p>
  </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
<?php }
?>