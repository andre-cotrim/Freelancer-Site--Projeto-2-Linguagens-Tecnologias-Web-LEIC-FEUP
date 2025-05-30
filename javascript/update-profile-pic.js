document.getElementById('profile_picture').addEventListener('change', function () {
  const fileInput = this;
  const file = fileInput.files[0];
  if (!file) return;

  const uploadMessage = document.getElementById('uploadMessage');
  uploadMessage.textContent = ''; // clear old messages

  // Create FormData and append the file
  const formData = new FormData();
  formData.append('profile_image', file);
  formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

  fetch('/api/update-profile-picture.php', {
    method: 'POST',
    body: formData,
    credentials: 'same-origin' // send cookies/session
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Update the profile image preview
        const profileImage = document.getElementById('profilePicturePreview');

        // To avoid cached image, add a timestamp param
        profileImage.src = data.imagePath;
        uploadMessage.style.color = 'green';
        uploadMessage.textContent = 'Profile picture updated!';
      } else {
        uploadMessage.style.color = 'red';
        uploadMessage.textContent = data.message || 'Failed to upload image.';
      }
    })
    .catch(() => {
      uploadMessage.style.color = 'red';
      uploadMessage.textContent = 'Error uploading image.';
    });
});

document.getElementById('deleteProfilePicBtn').addEventListener('click', function () {
  const uploadMessage = document.getElementById('uploadMessage');
  uploadMessage.textContent = ''; // clear old messages
  const formData = new FormData();
  formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');
  fetch('../api/update-profile-picture.php', {
    method: 'POST',
    credentials: 'include', // include session cookie
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Profile picture deleted and reset to default.');
        // Optionally update the <img> element
        const profileImg = document.getElementById('profilePicturePreview');
        profileImg.src = data.imagePath;
        uploadMessage.style.color = 'green';
        uploadMessage.textContent = 'Profile picture set to default!';
      } else {
        uploadMessage.style.color = 'red';
        uploadMessage.textContent = 'Failed to delete image.' + (data.message ? ': ' + data.message : '');
      }
    })
    .catch(error => {
      alert('Unexpected error: ' + error.message);
    });
});