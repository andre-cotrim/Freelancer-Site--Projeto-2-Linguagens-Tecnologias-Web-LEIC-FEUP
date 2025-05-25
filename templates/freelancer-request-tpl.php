<?php

declare(strict_types=1);
require_once(__DIR__ . '/../classes/freelancer-request-class.php');
?>

<?php
function drawFreelancerRequest(FreelancerRequest $request): void{
?>
  <article id="freelancer-request" data-request-id="<?php echo htmlspecialchars(strval($request->id), ENT_QUOTES, 'UTF-8'); ?>">
    <h3>Requested by: <?php echo htmlspecialchars($request->name, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p>Username: <?php echo htmlspecialchars($request->username, ENT_QUOTES, 'UTF-8'); ?></p>
    <p>Email: <?php echo htmlspecialchars($request->email, ENT_QUOTES, 'UTF-8'); ?></p>
    <p>Motivation: <?php echo htmlspecialchars($request->motivation, ENT_QUOTES, 'UTF-8'); ?></p>
    <p>Request Date: <?php echo htmlspecialchars($request->request_date, ENT_QUOTES, 'UTF-8'); ?></p>
    <div class="freelancer-buttons">
      <button type="button" class="accept-request" data-action="acceptRequest" data-request-id="<?php echo htmlspecialchars(strval($request->id), ENT_QUOTES, 'UTF-8'); ?>">Accept</button>
      <button type="button" class="reject-request" data-action="rejectRequest" data-request-id="<?php echo htmlspecialchars(strval($request->id), ENT_QUOTES, 'UTF-8'); ?>">Reject</button>
    </div>
  </article>
<?php } ?>

<?php
function drawFreelancerRequests(array $requests): void{
?>
  <section class="grid" aria-label="List of Requests to become a Freelancer">
    <?php if (!empty($requests)) : ?>
      <?php foreach ($requests as $request) : ?>
        <?php drawFreelancerRequest($request); ?>
      <?php endforeach; ?>
    <?php else : ?>
      <div class="no-results">
        <h3>We didn't find any requests.</h3>
      </div>
    <?php endif; ?>
  </section>
<?php
} ?>

<?php
function drawBecomeFreelancerForm(): void { ?>
  <h1>Welcome to the world of freelancing — where your skills meet freedom, and every project is a new adventure</h1>
  <form action="../api/become-freelancer.php" class="becomefreelancerform" method="POST">
      <legend>Become a Freelancer!</legend>
      <label for="motivation">Motivation</label>
      <p>Write a short motivation text explaining why you want to become a freelancer and what you plan to do as one</p>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
      <textarea id="motivation" name="motivation" rows="6" required></textarea>
      <button type="submit" class="submit-auth">Apply!</button>
      <?php if (!empty($message)): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div> 
      <?php endif; ?>
  </form>
<?php }
?>