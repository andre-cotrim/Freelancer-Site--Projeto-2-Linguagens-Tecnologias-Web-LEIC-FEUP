document.addEventListener('DOMContentLoaded', () => {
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
            div.classList.add('message', msg.sender_id === USER_ID ? 'sent' : 'received');
            div.innerHTML = `
                <p>${escapeHtml(msg.content)}</p>
                <small>${escapeHtml(msg.date)}</small>
            `;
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
        const res = await fetch(`../api/get-messages.php?contact_id=${contactId}`);
        const data = await res.json();
        renderMessages(data);
    }

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!textarea.value.trim()) return;

        const formData = new FormData(form);
        const res = await fetch('../api/send-message.php', {
            method: 'POST',
            body: formData,
        });

        if (res.ok) {
            textarea.value = '';
            textarea.dispatchEvent(new Event('input'));
            fetchMessages();
        }
    });

    textarea?.addEventListener('keypress', e => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form?.requestSubmit();
        }
    });

    setInterval(fetchMessages, 30000); // Right now 30s to not spam the terminal but later use like 3s
    fetchMessages();
});
