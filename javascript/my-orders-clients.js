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

attachCancelButtons();

const cancelButtons = document.querySelectorAll('button[data-action="cancelOrder"]');


cancelButtons.forEach(button => {
  button.addEventListener('click', () => handleCancel(button));
});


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

accordion();