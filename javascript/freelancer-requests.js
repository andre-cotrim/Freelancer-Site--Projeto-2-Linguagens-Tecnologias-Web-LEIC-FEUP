const acceptButtons = document.querySelectorAll('button[data-action="acceptRequest"]');
const rejectButtons = document.querySelectorAll('button[data-action="rejectRequest"]');

acceptButtons.forEach(button => {
  button.addEventListener('click', () => handleAcceptRequest(button));
});

rejectButtons.forEach(button => {
  button.addEventListener('click', () => handleRejectRequest(button));
});

function handleAcceptRequest(button) {
    console.log('Accepting request...');
    const requestId = button.dataset.requestId;
    const article = document.querySelector(`article[data-request-id="${requestId}"]`);
  
    fetch('../api/accept-freelancer-request.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ request_id: requestId })
    })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
          article.remove();
          checkIfNoRequestsLeft();
        }
      } else {
        alert(json.error || 'Failed to accept request');
      }
    })
    .catch(() => {
      alert('Network error. Please try again.');
    });
  }
  
function handleRejectRequest(button) {
    console.log('Rejecting request...');
    const requestId = button.dataset.requestId;
    const article = document.querySelector(`article[data-request-id="${requestId}"]`);
  
    fetch('../api/reject-freelancer-request.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ request_id: requestId })
    })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
          article.remove();
          checkIfNoRequestsLeft();
        }
      } else {
        alert(json.error || 'Failed to reject request');
      }
    })
    .catch(() => {
      alert('Network error. Please try again.');
    });
  }
  
function checkIfNoRequestsLeft() {
    const requestArticles = document.querySelectorAll('article[data-request-id]');
    if (requestArticles.length === 0) {
      const noRequestsMsg = document.createElement('p');
      noRequestsMsg.id = 'no-requests-msg';
      noRequestsMsg.textContent = 'No more requests.';
      document.querySelector('main').appendChild(noRequestsMsg);
    }
}
  