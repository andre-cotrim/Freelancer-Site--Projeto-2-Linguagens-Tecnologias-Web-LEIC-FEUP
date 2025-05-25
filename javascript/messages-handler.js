const form = document.querySelector('#sendMessageForm');
const textarea = form?.querySelector('textarea');
const conversation = document.querySelector('.conversation');
const contactId = new URLSearchParams(window.location.search).get('contact_id');

function scrollToBottom() {
    if (conversation) conversation.scrollTop = conversation.scrollHeight;
}

function renderMessages(messages) {
    conversation.innerHTML = '';
    messages.forEach(msg => {
        const div = document.createElement('div');
        div.classList.add('message-bubble', msg.sender_id === USER_ID ? 'sent' : 'received');

        let contentHtml = '';
        if (msg.content) {
            contentHtml += `<p>${escapeHtml(msg.content)}</p>`;
        }

        if (msg.file_path) {
            const fileName = msg.file_name || msg.file_path.split('/').pop();
            contentHtml += `
                <p class="message-file">
                    <a href="${escapeHtml(msg.file_path)}" download="${escapeHtml(fileName)}">
                        📎 ${escapeHtml(fileName)}
                    </a>
                </p>
            `;
        }
        if (msg.service_id) {
            contentHtml += `<a href="../pages/service.php?id=${msg.service_id}">Related to an order on this service.</a>`;
        }

        contentHtml += `<small>${escapeHtml(msg.date)}</small>`;
        div.innerHTML = contentHtml;
        conversation.appendChild(div);
    });
    scrollToBottom();
}


function escapeHtml(str) {
    return str.replace(/[&<>"']/g, match => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;',
        '"': '&quot;', "'": '&#039;'
    })[match]);
}

async function fetchMessages() {
    if (!contactId) return;

    const res = await fetch('../api/get-messages.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ contact_id: contactId, csrf_token: document.getElementById('csrf-token')?.value || '' })
    });

    const data = await res.json();
    renderMessages(data);
}

form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fileInput = document.getElementById('messageFileInput');
    const message = textarea.value.trim();
    const file = fileInput?.files[0];
    if (!message && !file) {
        alert('Please enter a message or attach a file.');
        return;
    }
    const formData = new FormData(form);
    formData.append('csrf_token', document.getElementById('csrf-token')?.value || '');
    const res = await fetch('../api/send-message.php', {
        method: 'POST',
        body: formData,
    });
    if (res.ok) {
        textarea.value = '';
        textarea.dispatchEvent(new Event('input'));
        fetchMessages();
        document.getElementById('messageFileInput').value = '';
    } else {
        alert('An error occurred while sending the message.');
    }
});

textarea?.addEventListener('keypress', e => {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        form?.requestSubmit();
    }
});

setInterval(fetchMessages, 30000); // Right now 30s to not spam the terminal but later use like 3s