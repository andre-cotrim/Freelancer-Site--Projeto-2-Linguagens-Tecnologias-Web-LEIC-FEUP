function attachCancelButtons() {
  const pendingOrdersSection = document.querySelector('#pending-orders');
  if (!pendingOrdersSection) return;

  const orders = pendingOrdersSection.querySelectorAll('article');
  orders.forEach(order => {
    const button = document.createElement('button');
    button.textContent = 'Cancel Order';
    button.type = 'button';
    button.dataset.action = 'cancelOrder';
    button.dataset.orderId = order.dataset.orderId || '';
    order.appendChild(button);
  });
}

function attachReviewButton(order) {
  if (!order || !order.dataset.orderId) return;
  if (order.dataset.reviewed === 'true') {
    const hasReview = document.createElement('p');
    hasReview.textContent = 'Review submitted.';
    order.appendChild(hasReview);
    return;
  }
  const button = document.createElement('button');
  button.textContent = 'Submit a Review';
  button.type = 'button';
  button.dataset.action = 'submitReview';
  button.dataset.orderId = order.dataset.orderId || '';
  button.dataset.clientId = order.dataset.clientId || '';
  order.appendChild(button);
}

function attachReviewButtons() {
  const completedOrdersSection = document.querySelector('#completed-orders');
  if (!completedOrdersSection) return;
  const orders = completedOrdersSection.querySelectorAll('article');
  orders.forEach(order => attachReviewButton(order));
}

function handleReview(button) {
  button.addEventListener('click', () => {
    const orderId = button.dataset.orderId;
    if (orderId) {
      window.location.href = `../pages/review.php?order_id=${encodeURIComponent(orderId)}`;
    }
  });
}

function handleCancel(button) {
  const orderId = button.dataset.orderId;
  const article = document.querySelector(`#pending-orders article[data-order-id="${orderId}"]`);

  fetch('/../api/cancel-order.php', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ order_id: orderId, csrf_token: document.getElementById('csrf-token')?.value || '' })
  })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
          // Remove cancel button and other buttons if any
          article.remove();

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

function accordion() {
  const headers = document.querySelectorAll('.accordion-header');

  headers.forEach(header => {
    header.addEventListener('click', () => {
      const content = header.nextElementSibling;
      const isOpen = content.classList.contains('open');
      // Close all
      document.querySelectorAll('.accordion-content').forEach(c => {
        c.style.maxHeight = null;
        c.classList.remove('open');
      });
      document.querySelectorAll('.accordion-header').forEach(h => {
        h.classList.remove('active');
      });
      // Toggle this one
      if (!isOpen) {
        header.classList.add('active');
        content.classList.add('open');
        content.style.maxHeight = content.scrollHeight + "px";
      }
    });
  });
}

function removePlacedBy() {
  const placedByElements = document.querySelectorAll('#placedBy');
  placedByElements.forEach(el => {
    el.remove();
  });
}

removePlacedBy();

attachCancelButtons();

const cancelButtons = document.querySelectorAll('button[data-action="cancelOrder"]');

cancelButtons.forEach(button => {
  button.addEventListener('click', () => handleCancel(button));
});

attachReviewButtons();

const reviewButtons = document.querySelectorAll('button[data-action="submitReview"]');

reviewButtons.forEach(button => {
  button.addEventListener('click', () => handleReview(button));
});

accordion();