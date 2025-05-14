function attachAcceptRejectButtons() {
    const pendingOrdersSection = document.querySelector('#pending-orders');
    if (!pendingOrdersSection) return;
  
    const orders = pendingOrdersSection.querySelectorAll('article');
    orders.forEach(order => {
      const acceptButton = document.createElement('button');
      acceptButton.textContent = 'Accept';
      acceptButton.type = 'button';
      acceptButton.dataset.action = 'acceptOrder';
      acceptButton.dataset.orderId = order.dataset.orderId || '';
  
      const rejectButton = document.createElement('button');
      rejectButton.textContent = 'Reject';
      rejectButton.type = 'button';
      rejectButton.dataset.action = 'rejectOrder';
      rejectButton.dataset.orderId = order.dataset.orderId || '';
  
      order.appendChild(acceptButton);
      order.appendChild(rejectButton);
    });
}

attachAcceptRejectButtons();
  