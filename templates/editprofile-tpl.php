<?php 
declare(strict_types = 1); 

// TEM VULNERABILIDADES XSS
function drawEditClientProfile(User $client, array $passwordErrors = [], string $error): void { ?>
  <div class="profile-container">
    <h1>Edit Client Profile</h1>
    <?php if (!empty($error)): ?>
      <div class="message">
          <div><?= htmlspecialchars($error) ?></div>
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
    <form action="editclientprofile.php" method="POST" enctype="multipart/form-data">
      <label for="name" class="edit-profile">Name:</label>
      <input type="text" id="name" name="name" value="<?= $client->name ?>" required>
      
      <label for="username" class="edit-profile">Username:</label>
      <input type="text" id="username" name="username" value="<?=$client->username ?>" required>

      <label for="bio" class="edit-profile">Bio:</label>
      <textarea id="bio" name="bio" rows="5"><?= $client->bio ?></textarea>

      <label for="location" class="edit-profile">Location:</label>
      <input type="text" id="location" name="location" value="<?= $client->location ?>">

      <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
      <button type="submit" class="submit-button">Save Changes</button>
    </form>

    <!-- Modal para editar password -->
    <div id="passwordModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closePasswordModal()">&times;</span>
        <h2>Editar Password</h2>
        <?php if (!empty($passwordErrors)): ?>
          <div class="password-errors">
            <?php foreach ($passwordErrors as $error): ?>
              <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form action="editclientprofile.php" method="POST">
          <label for="new_password">Nova Password:</label>
          <input type="password" id="new_password" name="new_password" minlength="8" required>
          <label for="confirm_new_password">Confirmar Nova Password:</label>
          <input type="password" id="confirm_new_password" name="confirm_new_password" minlength="8" required>
          <button type="submit" class="submit-button">Guardar Password</button>
          <button type="button" class="cancel-btn" onclick="closePasswordModal()">Cancelar</button>
        </form>
      </div>
    </div>
  </div>
  <script src="../javascript/update-profile-pic.js" defer></script>
<?php }

function drawEditFreelancerProfile(User $freelancer, array $passwordErrors = [], string $error = ""): void { ?>
  <div class="profile-container">
    <h1>Edit Freelancer Profile</h1>
<<<<<<< HEAD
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
=======
<<<<<<< HEAD
    <?php if (!empty($error)): ?>
      <div class="message">
          <div><?= $error ?></div>
      </div>
    <?php endif; ?>
    <form action="editfreelancerprofile.php" method="POST"  enctype="multipart/form-data">
=======
>>>>>>> d918739a7d6cd33b94d512946859594ce96d401b
    <form action="../pages/editfreelancerprofile.php" method="POST" enctype="multipart/form-data">
>>>>>>> 6049c6c1e78c03d338f1951b066cc07a46a7cd96
      <label for="name" class="edit-profile">Name:</label>
      <input type="text" id="name" name="name" value="<?= $freelancer->name ?>" required>
      
      <label for="username" class="edit-profile">Username:</label>
      <input type="text" id="username" name="username" value="<?= $freelancer->username ?>" required>

      <label for="bio" class="edit-profile">Bio:</label>
      <textarea id="bio" name="bio" rows="5"><?= $freelancer->bio ?></textarea>
      

      <label for="location" class="edit-profile">Location:</label>
      <input type="text" id="location" name="location" value="<?= $freelancer->location ?>">

      <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
      <button type="submit" class="submit-button">Save Changes</button>
    </form>

    <!-- Modal para editar password -->
    <div id="passwordModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closePasswordModal()">&times;</span>
        <h2>Editar Password</h2>
        <?php if (!empty($passwordErrors)): ?>
          <div class="password-errors">
            <?php foreach ($passwordErrors as $error): ?>
              <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form action="editfreelancerprofile.php" method="POST">
          <label for="new_password">Nova Password:</label>
          <input type="password" id="new_password" name="new_password" minlength="8" required>
          <label for="confirm_new_password">Confirmar Nova Password:</label>
          <input type="password" id="confirm_new_password" name="confirm_new_password" minlength="8" required>
          <button type="submit" class="submit-button">Guardar Password</button>
          <button type="button" class="cancel-btn" onclick="closePasswordModal()">Cancelar</button>
        </form>
      </div>
    </div>
  </div>
   <script src="../javascript/update-profile-pic.js" defer></script>
<?php }
?>