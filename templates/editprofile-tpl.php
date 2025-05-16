<?php 
declare(strict_types = 1); 

function drawEditClientProfile(array $client, array $passwordErrors = []): void { ?>
  <div class="profile-container">
    <h1>Edit Client Profile</h1>
    <form action="editclientprofile.php" method="POST" enctype="multipart/form-data">
      <label for="name" class="edit-profile">Name:</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($client['name']) ?>" required>
      
      <label for="username" class="edit-profile">Username:</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($client['username']) ?>" required>

      <label for="location" class="edit-profile">Location:</label>
      <input type="text" id="location" name="location" value="<?= htmlspecialchars($client['location']) ?>">

      <label for="profile_picture" class="edit-profile">Profile Picture:</label>
      <img src="<?= htmlspecialchars($client['profile_pic']) ?>" alt="">
      <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

      <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
      <button type="submit" class="submit-button">Save Changes</button>
    </form>

    <!-- Modal para editar password -->
    <div id="passwordModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closePasswordModal()">&times;</span>
        <h2>Editar Password</h2>
        <?php if (!empty($passwordErrors)): ?>
          <div class="password-errors" style="color: red; margin-bottom: 1rem;">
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
<?php }
?>

<?php
function drawEditFreelancerProfile(array $freelancer, array $passwordErrors = []): void { ?>
  <div class="profile-container">
    <h1>Edit Freelancer Profile</h1>
    <form action="editfreelancerprofile.php" method="POST" class="edit-freelancer-form" enctype="multipart/form-data">
      <label for="name" class="edit-profile">Name:</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($freelancer['name']) ?>" required>
      
      <label for="username" class="edit-profile">Username:</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($freelancer['username']) ?>" required>

      <label for="bio" class="edit-profile">Bio:</label>
      <textarea id="bio" name="bio" rows="5"><?= htmlspecialchars($freelancer['bio']) ?></textarea>

      <label for="location" class="edit-profile">Location:</label>
      <input type="text" id="location" name="location" value="<?= htmlspecialchars($freelancer['location']) ?>">

      <label for="profile_picture" class="edit-profile">Profile Picture:</label>
      <img src="<?= htmlspecialchars($freelancer['profile_pic']) ?>" alt="">

      <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
      <button type="submit" class="submit-button">Save Changes</button>
    </form>

    <!-- Modal para editar password -->
    <div id="passwordModal" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closePasswordModal()">&times;</span>
        <h2>Editar Password</h2>
        <?php if (!empty($passwordErrors)): ?>
          <div class="password-errors" style="color: red; margin-bottom: 1rem;">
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
<?php }
?>