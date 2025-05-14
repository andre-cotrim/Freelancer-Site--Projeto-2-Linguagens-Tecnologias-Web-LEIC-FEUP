const acceptButtons = document.querySelectorAll('button[data-action="acceptOrder"]');
const rejectButtons = document.querySelectorAll('button[data-action="rejectOrder"]');
const cancelButtons = document.querySelectorAll('button[data-action="cancelOrder"]');

acceptButtons.forEach(button => {
  button.addEventListener('click', () => handleAccept(button));
});

rejectButtons.forEach(button => {
  button.addEventListener('click', () => handleReject(button));
});

cancelButtons.forEach(button => {
  button.addEventListener('click', () => handleCancel(button));
});

function handleAccept(button) {
    const orderId = button.dataset.orderId; // Get the order ID from button attribute
    const article = document.querySelector(`#pending-orders article[data-order-id="${orderId}"]`);
  
    fetch('/../api/accept-order.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ order_id: orderId })
    })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
        // Remove buttons
        article.querySelectorAll('button').forEach(btn => btn.remove());

        // Handle open-orders section (create if needed)
        let openOrdersSection = document.getElementById('open-orders');
        let pendingSection = document.getElementById('pending-orders');
        if (!openOrdersSection) {
          // Create header
          const header = document.createElement('h2');
          header.textContent = 'My Open Orders';
          document.querySelector('main').appendChild(header);

          // Create section
          openOrdersSection = document.createElement('section');
          openOrdersSection.id = 'open-orders';
          document.querySelector('main').appendChild(openOrdersSection);
        }

        // Move article
        openOrdersSection.appendChild(article);

        // Check if pending-orders is empty now
        if (pendingSection && pendingSection.children.length === 0) {
          const pendingHeader = pendingSection.previousElementSibling;
          if (pendingHeader && pendingHeader.tagName.toLowerCase() === 'h2') {
            pendingHeader.remove();
          }
          pendingSection.remove();
        }
        }
      } else {
        alert(json.error || 'Failed to accept order');
      }
    })
    .catch(() => {
      alert('Network error. Please try again.');
    });
  }

function handleReject(button) {
    const orderId = button.dataset.orderId; // Get the order ID from button attribute
    const article = document.querySelector(`#pending-orders article[data-order-id="${orderId}"]`);
  
    fetch('/../api/reject-order.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ order_id: orderId })
    })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
          article.remove(); // Remove the article completely from the page
          const pendingSection = document.getElementById('pending-orders');
          if (pendingSection && pendingSection.children.length === 0) {
              const pendingHeader = pendingSection.previousElementSibling;
              if (pendingHeader && pendingHeader.tagName.toLowerCase() === 'h2') {
                pendingHeader.remove();
              }
              pendingSection.remove();
            }
          const sections = document.querySelectorAll('main > section');
          if (sections.length === 0) {
            let noOrdersSection = document.createElement('section');
            noOrdersSection.id = 'no-orders';
            let textParagraph = document.createElement('p');
            textParagraph.textContent = 'No orders yet.';
            noOrdersSection.appendChild(textParagraph);
            document.querySelector('main').appendChild(noOrdersSection);
        }
    }
      } else {
        alert(json.error || 'Failed to reject order');
      }
    })
    .catch(() => {
      alert('Network error. Please try again.');
    });
  }


  function handleCancel(button) {
    const orderId = button.dataset.orderId;
    const article = document.querySelector(`#pending-orders article[data-order-id="${orderId}"]`);
  
    fetch('/../api/cancel-order.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ order_id: orderId })
    })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
          // Remove cancel button and other buttons if any
          article.querySelectorAll('button').forEach(btn => btn.remove());
  
          // Handle cancelled-orders section (create if needed)
          let cancelledSection = document.getElementById('cancelled-orders');
          if (!cancelledSection) {
            const header = document.createElement('h2');
            header.textContent = 'My Cancelled Orders';
            document.querySelector('main').appendChild(header);
  
            cancelledSection = document.createElement('section');
            cancelledSection.id = 'cancelled-orders';
            document.querySelector('main').appendChild(cancelledSection);
          }
  
          // Move the article
          cancelledSection.appendChild(article);
  
          // Check if pending-orders is empty now
          const pendingSection = document.getElementById('pending-orders');
          if (pendingSection && pendingSection.children.length === 0) {
            const pendingHeader = pendingSection.previousElementSibling;
            if (pendingHeader && pendingHeader.tagName.toLowerCase() === 'h2') {
              pendingHeader.remove();
            }
            pendingSection.remove();
          }
  
          // Check if no orders remain in any section
          const hasOrders = document.querySelector('main section');
          if (!hasOrders) {
            let noOrdersSection = document.createElement('section');
            noOrdersSection.id = 'no-orders';
            let textParagraph = document.createElement('p');
            textParagraph.textContent = 'No orders yet.';
            noOrdersSection.appendChild(textParagraph);
            document.querySelector('main').appendChild(noOrdersSection);
          }
        }
      } else {
        alert(json.error || 'Failed to cancel order');
      }
    })
    .catch(() => {
      alert('Network error. Please try again.');
    });
  }
  