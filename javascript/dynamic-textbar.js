const dinamicTextArea = document.querySelector('.send-message-form dinamicTextArea');
if (dinamicTextArea) {
    dinamicTextArea.addEventListener('input', () => {
        dinamicTextArea.style.height = 'auto';
        dinamicTextArea.style.height = Math.min(dinamicTextArea.scrollHeight, window.innerHeight * 0.4) + 'px';
    });
    dinamicTextArea.dispatchEvent(new Event('input'));
}