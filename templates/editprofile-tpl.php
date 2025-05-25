<?php

declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function drawEditClientProfile(User $client, array $error = null): void
{ ?>
  <div class="profile-container">
    <h1>Edit Client Profile</h1>
      <?php if (!empty($error)): ?>
  <div class="message">
    <?php foreach ($error as $err): ?>
      <div><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

    <div id="profile-picture-section" class="profile-settings-block">
      <img id="profilePicturePreview" class="profile-picture-preview"
        src="<?= $client->profilePic ? htmlspecialchars($client->profilePic) : "../uploads/default_profile_pic.jpg" ?>"
        alt="Profile Picture">

      <div id="uploadMessage" class="profile-upload-message"></div>

      <div class="profile-button-row">
        <label for="profile_picture" class="profile-upload-label">
          Upload New Picture
          <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
        </label>

        <button type="button" id="deleteProfilePicBtn" class="delete-button">Delete Profile Picture</button>
      </div>
    </div>
    <form method="POST" id= 'editprofile-form'>
      <label for="name" class="edit-profile">Name:</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($client->name) ?>" maxlength="100" required>

      <label for="username" class="edit-profile">Username:</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($client->username) ?>" maxlength="20" required>

      <label for="email" class="edit-profile">Email:</label>
      <input type="text" id="email" name="email" value="<?= htmlspecialchars($client->email) ?>" maxlength="254" required>

      <label for="bio" class="edit-profile">Bio:</label>
      <textarea id="bio" name="bio" rows="5" maxlength="500"><?= htmlspecialchars($client->bio) ?></textarea>

      <label for="location" class="edit-profile">Location:</label>
      <input type="text" id="location" name="location" value="<?= htmlspecialchars($client->location) ?>">

      <label for="timezone" class="edit-profile">Timezone:</label>
      <input type="text" id="timezone" name="timezone" value="<?= htmlspecialchars($client->timezone) ?>">

      <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
      <button type="submit" class="submit-button">Save Changes</button>
    </form>

    <!-- Modal para editar password -->
    <div id="passwordModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closePasswordModal()">&times;</span>
        <h2>Update Password</h2>
          <div class="password-errors"></div>
        <form id="editpassword-form" method="POST">
          <label for="new_password">New Password:</label>
          <input type="password" id="new_password" name="new_password" minlength="8" required>
          <label for="confirm_new_password">Confirm New Password:</label>
          <input type="password" id="confirm_new_password" name="confirm_new_password" minlength="8" required>
          <button type="submit" class="submit-button">Update Password</button>
          <button type="button" class="cancel-btn" onclick="closePasswordModal()">Cancel</button>
        </form>
      </div>
    </div>
  </div>
  <script src="../javascript/update-profile-pic.js" defer></script>
<?php }

function drawEditFreelancerProfile(User $freelancer,array $error = null): void
{ ?>
  <div class="profile-container">
    <h1>Edit Freelancer Profile</h1>
      <?php if (!empty($error)): ?>
  <div class="message">
    <?php foreach ($error as $err): ?>
      <div><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
    <div id="profile-picture-section" class="profile-settings-block">
      <img id="profilePicturePreview" class="profile-picture-preview"
        src="<?= $freelancer->profilePic ? htmlspecialchars($freelancer->profilePic) : "../uploads/default_profile_pic.jpg" ?>"
        alt="Profile Picture">

      <div id="uploadMessage" class="profile-upload-message"></div>

      <div class="profile-button-row">
        <label for="profile_picture" class="profile-upload-label">
          Upload New Picture
          <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
        </label>

        <button type="button" id="deleteProfilePicBtn" class="delete-button">Delete Profile Picture</button>
      </div>
    </div>
    <form action="../pages/editfreelancerprofile.php" method="POST" enctype="multipart/form-data">
      <label for="name" class="edit-profile">Name:</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($freelancer->name) ?>"  maxlength="100" required>

      <label for="username" class="edit-profile">Username:</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($freelancer->username) ?>" maxlength="20" required>

      <label for="email" class="edit-profile">Email:</label>
      <input type="text" id="email" name="email" value="<?= htmlspecialchars($freelancer->email) ?>" maxlength="254">

      <label for="bio" class="edit-profile">Bio:</label>
      <textarea id="bio" name="bio" rows="5" maxlength="500"><?= htmlspecialchars($freelancer->bio) ?></textarea>

      <label for="location" class="edit-profile">Location:</label>
      <input type="text" id="location" name="location" value="<?= htmlspecialchars($freelancer->location) ?>">

       <label for="timezone" class="edit-profile">Timezone:</label>
      <input type="text" id="timezone" name="timezone" value="<?= htmlspecialchars($freelancer->timezone) ?>">

      <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
      <button type="submit" class="submit-button">Save Changes</button>
    </form>

    <!-- Modal para editar password -->
    <div id="passwordModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closePasswordModal()">&times;</span>
        <h2>Update Password</h2>
        <div class="password-errors"></div>
        <form id="editpassword-form" method="POST">
          <label for="new_password">New Password:</label>
          <input type="password" id="new_password" name="new_password" minlength="8" required>
          <label for="confirm_new_password">Confirm New Password:</label>
          <input type="password" id="confirm_new_password" name="confirm_new_password" minlength="8" required>
          <button type="submit" class="submit-button">Update Password</button>
          <button type="button" class="cancel-btn" onclick="closePasswordModal()">Cancel</button>
        </form>
      </div>
    </div>
  </div>
  <script src="../javascript/update-profile-pic.js" defer></script>
<?php }
?>
