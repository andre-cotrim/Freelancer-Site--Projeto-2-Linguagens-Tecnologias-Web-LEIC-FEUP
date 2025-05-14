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
  