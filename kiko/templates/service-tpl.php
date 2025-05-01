<?php
    declare(strict_types = 1);

    require_once(__DIR__ . '/../classes/user-class.php');
    require_once(__DIR__ . '/../classes/service-class.php');
?>

<?php function drawServices(array $services): void { ?>
  <main>
    <h2 class="services-title">Services</h2>
    <?php if (empty($services)): ?>
        <div class="no-results">
            <h3>We couldn't find any services that match your search</h3>
            <p>Try another keyword to optimize your search.</p>
        </div>
    <?php else: ?>
    <section class="services-grid">
        <?php foreach ($services as $service): ?>
          <article class="service-card">
            <a href="../../kiko/pages/service.php?id=<?=$service->id?>">
            <figure>
              <img src="https://picsum.photos/300/200?random=<?= $service->id ?>" alt="Image for <?= htmlspecialchars($service->description) ?>">
              <figcaption>
                <h4><?= htmlspecialchars($service->description) ?></h4>
                <p><strong>Price:</strong> €<?= number_format($service->price, 2) ?></p>
                <p><strong>Provider:</strong> <?= htmlspecialchars($service->providerName) ?></p>
              </figcaption>
            </figure>
            </a>
          </article>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>
  </main>
<?php } ?>

<?php function drawService(Service $service, User $provider): void { ?>
  <link rel="stylesheet" href="../css/service.css">
  <main class="service-page">
      <section class="provider-info">
          <h3><?= htmlspecialchars($provider->name) ?></h3>
          <div class="provider-profile">
              <figure class="profile-pic-container">
                  <a href="../../andre/profile/client.php?id=<?= $provider->id ?>" class="profile-link">
                    <img src="https://picsum.photos/300/200?random=<?=$provider->id * 3?>" alt="<?= htmlspecialchars($provider->name) ?>'s profile picture" class="profile-pic" />
                  </a>
              </figure>
              <div class="profile-details">
                  <p><strong>Username:</strong> <?= htmlspecialchars($provider->username) ?></p>
                  <p><strong>Location:</strong> <?= htmlspecialchars($provider->location) ?></p>
                  <p><strong>Bio:</strong> <?= nl2br(htmlspecialchars($provider->bio)) ?></p>
                  <p><strong>Rating:</strong> <?= htmlspecialchars((string)$provider->rating) ?> / 5</p>
              </div>
          </div>
          <div class="provider-actions">
              <a href="messages.php?contact_id=<?= $provider->id ?>" class="contact-btn">Contact Me</a>
          </div>
      </section>
      <section class="service-details">
          <h2><?= htmlspecialchars($service->description) ?></h2>
          <div class="service-content">
              <div class="service-info">
                  <p><strong>Price:</strong> $<?= number_format($service->price, 2) ?></p>
                  <p><strong>Delivery Time:</strong> <?= $service->minDeliveryTimeDays ?> - <?= $service->maxDeliveryTimeDays ?> days</p>
                  <p><strong>Category:</strong> <?= htmlspecialchars((string)$service->categoryName) ?></p>
              </div>
          </div>
      </section>
  </main>
<?php } ?>
    

