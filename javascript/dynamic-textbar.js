document.addEventListener('DOMContentLoaded', () => {
    const textarea = document.querySelector('.send-message-form textarea');

    textarea.addEventListener('input', () => {
        textarea.style.height = 'auto'; 
        textarea.style.height = Math.min(textarea.scrollHeight, window.innerHeight * 0.4) + 'px';
    });

    textarea.dispatchEvent(new Event('input'));
});
