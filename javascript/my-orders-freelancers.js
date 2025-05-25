function attachAcceptRejectButtons() {
  const pendingOrdersSection = document.querySelector('#pending-orders');
  if (!pendingOrdersSection) return;

  const orders = pendingOrdersSection.querySelectorAll('article');
  orders.forEach(order => {
    const buttonContainer = document.createElement('div');
    buttonContainer.id = 'order-buttons'; // Add class for styling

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

    buttonContainer.appendChild(acceptButton);
    buttonContainer.appendChild(rejectButton);
    order.appendChild(buttonContainer);
  });
}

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

function attachCompleteButton(order) {
  const button = document.createElement('button');
  button.textContent = 'Complete Order';
  button.type = 'button';
  button.dataset.action = 'completeOrder';
  button.dataset.orderId = order.dataset.orderId || '';
  button.dataset.clientId = order.dataset.clientId || '';
  button.dataset.service = order.dataset.service || '';
  order.appendChild(button);
}

function attachCompleteButtons() {
  const openOrdersSection = document.querySelector('#open-orders');
  if (!openOrdersSection) return;

  const orders = openOrdersSection.querySelectorAll('article');
  orders.forEach(order => attachCompleteButton(order));
}

function attachReviewButton(order) {
  if (order.dataset.hasReview == 1) {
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
            const parent = pendingSection.parentElement;
            if (parent) {
              parent.remove();
            }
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

async function handleComplete(event) {
  const orderId = event.currentTarget.dataset.orderId;
  const clientId = event.currentTarget.dataset.clientId;
  const serviceId = event.currentTarget.dataset.service;

  // Create the modal background
  const modalOverlay = document.createElement('div');
  modalOverlay.style.position = 'fixed';
  modalOverlay.style.top = '0';
  modalOverlay.style.left = '0';
  modalOverlay.style.width = '100vw';
  modalOverlay.style.height = '100vh';
  modalOverlay.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
  modalOverlay.style.display = 'flex';
  modalOverlay.style.alignItems = 'center';
  modalOverlay.style.justifyContent = 'center';
  modalOverlay.style.zIndex = '1000';

  // Create the modal box
  const modalBox = document.createElement('div');
  modalBox.style.background = '#fff';
  modalBox.style.padding = '20px';
  modalBox.style.borderRadius = '8px';
  modalBox.style.boxShadow = '0 2px 10px rgba(0,0,0,0.2)';
  modalBox.style.width = '300px';
  modalBox.style.textAlign = 'center';

  // Modal content
  const heading = document.createElement('h3');
  heading.textContent = 'Complete Order';

  const fileInput = document.createElement('input');
  fileInput.type = 'file';
  fileInput.accept = '.txt, .pdf, .doc, .docx';

  // NEW: Text message field
  const messageInput = document.createElement('textarea');
  messageInput.placeholder = 'Optional message...';
  messageInput.maxLength = 300; // Limit the size
  messageInput.style.width = '100%';
  messageInput.style.marginTop = '10px';
  messageInput.style.height = '80px';
  messageInput.style.resize = 'vertical';


  const warningMessage = document.createElement('div');
  warningMessage.style.color = 'red';
  warningMessage.style.marginTop = '10px';
  warningMessage.style.display = 'none';
  warningMessage.textContent = 'Please attach a file before submitting.';



  const submitButton = document.createElement('button');
  submitButton.textContent = 'Submit';
  submitButton.style.marginTop = '10px';

  const cancelButton = document.createElement('button');
  cancelButton.textContent = 'Cancel';
  cancelButton.style.marginLeft = '10px';

  // Event: cancel closes the modal
  cancelButton.addEventListener('click', () => {
    document.body.removeChild(modalOverlay);
  });

  submitButton.addEventListener('click', async () => {
    const file = fileInput.files[0];

    if (!file) {
      alert('Please attach a file before submitting.');
      return;
    }


    // Allowed MIME types
    const allowedTypes = [
      'text/plain',
      'application/pdf',
      'application/msword', // .doc
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document' // .docx
    ];

    if (!allowedTypes.includes(file.type)) {
      alert('Invalid file type. Please upload a .txt, .pdf, .doc, or .docx file.');
      return;
    }

    warningMessage.style.display = 'none';

    // Prepare form data
    const formData = new FormData();
    formData.append('orderId', orderId);
    formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');

    const messageFormData = new FormData();
    messageFormData.append('message', messageInput.value);
    messageFormData.append('receiver_id', clientId);
    messageFormData.append('file', file);
    messageFormData.append('csrf_token', document.getElementById('csrf-token')?.value || '');
    messageFormData.append('service_id', serviceId);

    const messageRes = await fetch('../api/send-message.php', {
      method: 'POST',
      body: messageFormData,
    });

    const messageData = await messageRes.json();

    if (!messageData.success) {
      warningMessage.textContent = messageData.message || 'Something went wrong.';
      warningMessage.style.display = 'block';
      return;
    }

    formData.append('filePath', messageData.filePath);
    const completeRes = await fetch('../api/complete-order.php', {
      method: 'POST',
      body: formData
    });

    const completeData = await completeRes.json();

    if (completeData.success) {
      document.body.removeChild(modalOverlay);

      const article = document.querySelector(`#open-orders article[data-order-id="${orderId}"]`);
      if (!article) return;

      // Remove buttons (assumes all action buttons should go away)
      article.querySelectorAll('button').forEach(btn => btn.remove());

      // Find open/completed sections
      const openSection = document.getElementById('open-orders');
      let completedSection = document.getElementById('completed-orders');
      let completedAccordion = completedSection?.closest('.accordion-item');

      // Create completed section if it doesn't exist
      if (!completedSection) {
        // Accordion item
        completedAccordion = document.createElement('div');
        completedAccordion.className = 'accordion-item';

        // Accordion header
        const completedHeader = document.createElement('button');
        completedHeader.className = 'accordion-header';
        completedHeader.textContent = 'My Completed Orders';

        // Accordion content section
        completedSection = document.createElement('section');
        completedSection.className = 'accordion-content grid';
        completedSection.id = 'completed-orders';

        completedAccordion.appendChild(completedHeader);
        completedAccordion.appendChild(completedSection);

        document.querySelector('main').appendChild(completedAccordion);
        oneAccordion(completedHeader);
      }
      completedSection.appendChild(article);

      // Check if open section is now empty
      if (openSection && openSection.children.length === 0) {
        const openAccordion = openSection.parentElement;
        if (openAccordion) openAccordion.remove();
      }
    } else {
      warningMessage.textContent = data.message || 'Something went wrong.';
      warningMessage.style.display = 'block';
    }

  });


  // Assemble modal
  modalBox.appendChild(heading);
  modalBox.appendChild(fileInput);
  modalBox.appendChild(messageInput);
  modalBox.appendChild(submitButton);
  modalBox.appendChild(cancelButton);
  modalOverlay.appendChild(modalBox);
  document.body.appendChild(modalOverlay);
}

function handleAccept(button) {
  const orderId = button.dataset.orderId; // Get the order ID from button attribute
  const article = document.querySelector(`#pending-orders article[data-order-id="${orderId}"]`);

  fetch('/../api/accept-order.php', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ order_id: orderId, csrf_token: document.getElementById('csrf-token')?.value || '' })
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
          let openAccordion = openOrdersSection?.closest('.accordion-item');

          // Create completed section if it doesn't exist
          if (!openOrdersSection) {
            // Accordion item
            openAccordion = document.createElement('div');
            openAccordion.className = 'accordion-item';
          
            // Accordion header
            const openHeader = document.createElement('button');
            openHeader.className = 'accordion-header';
            openHeader.textContent = 'My Open Orders';
          
            // Accordion content section
            openOrdersSection = document.createElement('section');
            openOrdersSection.className = 'accordion-content grid';
            openOrdersSection.id = 'open-orders';
          
            openAccordion.appendChild(openHeader);
            openAccordion.appendChild(openOrdersSection);
          
            document.querySelector('main').appendChild(openAccordion);
            oneAccordion(openHeader);
          }
          openOrdersSection.appendChild(article);

          attachCompleteButton(article);
          let completeButton = article.querySelectorAll('button[data-action="completeOrder"]');
          completeButton.forEach(button => {
            button.addEventListener('click', (event) => { handleComplete(event); });
          });
          // Check if pending-orders is empty now
          if (pendingSection && pendingSection.children.length === 0) {
            const parent = pendingSection.parentElement;
            if (parent) {
              parent.remove();
            }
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
    body: JSON.stringify({ order_id: orderId, csrf_token: document.getElementById('csrf-token')?.value || '' })
  })
    .then(response => response.json())
    .then(json => {
      if (json.success) {
        if (article) {
          article.remove(); // Remove the article completely from the page
          const pendingSection = document.getElementById('pending-orders');
          if (pendingSection && pendingSection.children.length === 0) {
            const parent = pendingSection.parentElement;
            if (parent) {
              parent.remove();
            }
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

function oneAccordion(header) {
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
}

function accordion() {
  const headers = document.querySelectorAll('.accordion-header');

  headers.forEach(header => {
    oneAccordion(header);
  });
}

function createOrderArticle(order) {
  const article = document.createElement('article');
  article.className = 'order';

  const articleId = statusMap[order.status]?.sectionId || 'order';
  article.id = articleId;
  article.dataset.orderId = order.id;
  article.dataset.clientId = order.buyerId;
  article.dataset.hasReview = order.hasReview ? 1 : 0;

  const figure = document.createElement('figure');
  const img = document.createElement('img');
  img.src = order.imagePath || '../uploads/default_service_pic.jpg';
  img.alt = 'Order Image';

  const caption = document.createElement('figcaption');
  caption.textContent = order.serviceDescription || '';

  figure.appendChild(img);
  figure.appendChild(caption);
  article.appendChild(figure);

  const lang = document.createElement('p');
  lang.innerHTML = `<strong>Language:</strong> ${order.languageName || ''}`; //safe because languageName is sanitized in the backend
  article.appendChild(lang);
  const price = document.createElement('p');
  price.innerHTML = `<strong>Price:</strong> €${order.negotiatedPrice || '0.00'} (${order.originalPrice - order.negotiatedPrice} below the normal price)`;
  article.appendChild(price);
  const placer = document.createElement('p');
  placer.id = 'placedBy';
  placer.innerHTML = `<strong>Placed by:</strong> ${order.buyerName || ''}`;
  article.appendChild(placer);
  const comment = document.createElement('p');
  comment.innerHTML = `<strong>Comment:</strong> ${order.comment}`;
  article.appendChild(comment);

  return article;
}

function renderOrders(orders, ordersContainer) {
  ordersContainer.innerHTML = '';

  const grouped = {
    0: [],
    1: [],
    2: [],
  };

  for (const order of orders) {
    if (grouped.hasOwnProperty(order.status)) {
      grouped[order.status].push(order);
    }
  }

  let anyOrders = false;

  for (const [statusKey, ordersList] of Object.entries(grouped)) {
    if (ordersList.length === 0) continue;

    anyOrders = true;

    const { title, sectionId } = statusMap[statusKey];

    const accordionItem = document.createElement('div');
    accordionItem.className = 'accordion-item';

    const headerButton = document.createElement('button');
    headerButton.className = 'accordion-header';
    headerButton.textContent = title;

    const section = document.createElement('section');
    section.className = 'accordion-content grid';
    section.id = sectionId;

    for (const order of ordersList) {
      section.appendChild(createOrderArticle(order));
    }

    accordionItem.appendChild(headerButton);
    accordionItem.appendChild(section);
    ordersContainer.appendChild(accordionItem);
  }

  if (!anyOrders) {
    const noOrders = document.createElement('section');
    noOrders.id = 'no-orders';

    const p = document.createElement('p');
    p.textContent = 'No orders yet.';
    noOrders.appendChild(p);

    ordersContainer.appendChild(noOrders);
  }
  accordion();
}

function fetchOrders(type) {
    fetch('../api/get-orders.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ type , csrf_token: document.getElementById('csrf-token')?.value || '' })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success || !Array.isArray(data.orders)) {
            throw new Error(data.error || 'Failed to fetch orders.');
        }

        renderOrders(data.orders, ordersContainer);

        if (type === 'sent') {
            attachCancelButtons();
            document
              .querySelectorAll('button[data-action="cancelOrder"]')
              .forEach(btn => btn.addEventListener('click', () => handleCancel(btn)));
            attachReviewButtons();
            document
              .querySelectorAll('button[data-action="submitReview"]')
              .forEach(btn => btn.addEventListener('click', () => handleReview(btn)));
            removePlacedBy();
        } else {
            attachAcceptRejectButtons();

            document
              .querySelectorAll('button[data-action="acceptOrder"]')
              .forEach(btn => btn.addEventListener('click', () => handleAccept(btn)));

            document
              .querySelectorAll('button[data-action="rejectOrder"]')
              .forEach(btn => btn.addEventListener('click', () => handleReject(btn)));

            attachCompleteButtons();
            document
              .querySelectorAll('button[data-action="completeOrder"]')
              .forEach(btn => btn.addEventListener('click', e => handleComplete(e)));
        }
    })
    .catch(err => {
        ordersContainer.innerHTML = `<p>Error loading orders: ${err.message}</p>`;
    });
}

function removePlacedBy() {
  const placedByElements = document.querySelectorAll('#placedBy');
  placedByElements.forEach(el => {
    el.remove();
  });
}

attachAcceptRejectButtons();
attachCompleteButtons();

let acceptButtons = document.querySelectorAll('button[data-action="acceptOrder"]');
let rejectButtons = document.querySelectorAll('button[data-action="rejectOrder"]');
let completeButtons = document.querySelectorAll('button[data-action="completeOrder"]');

acceptButtons.forEach(button => {
  button.addEventListener('click', () => handleAccept(button));
});

rejectButtons.forEach(button => {
  button.addEventListener('click', () => handleReject(button));
});

completeButtons.forEach(button => {
  button.addEventListener('click', (event) => { handleComplete(event); });
});


const sentBtn = document.getElementById('view-sent');
const receivedBtn = document.getElementById('view-received');
const ordersContainer = document.getElementById('orders-container');

const statusMap = {
  0: { title: 'My Pending Orders', sectionId: 'pending-orders' },
  1: { title: 'My Open Orders', sectionId: 'open-orders' },
  2: { title: 'My Completed Orders', sectionId: 'completed-orders' }
};

sentBtn.addEventListener('click', () => fetchOrders('sent'));
receivedBtn.addEventListener('click', () => fetchOrders('received'));

accordion();

document.querySelectorAll('.toggle-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    // Add your logic here to show/hide the correct orders
  });
});