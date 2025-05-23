// Available languages are injected into the page via PHP
const languageInput = document.getElementById('language_input');
const selectedLanguagesList = document.getElementById('selected_languages_list');
const hiddenSelectedLanguages = document.getElementById('selected_languages_ids');

let selectedLanguages = [];

// Handle user input to add a language
languageInput.addEventListener('input', function () {
    const query = this.value.toLowerCase();
    const match = availableLanguages.find(lang => lang.name.toLowerCase() === query);

    const idStr = String(match?.id); // Ensure string comparison
    if (match && !selectedLanguages.includes(idStr)) {
        selectedLanguages.push(idStr);
        addSelectedLanguage(match.name, idStr);
        this.value = '';
        updateHiddenField();
    }
});

// Add a selected language to the visible list
function addSelectedLanguage(name, id) {
    const li = document.createElement('li');
    li.textContent = name;
    li.dataset.id = id;
    li.style.cursor = 'pointer';
    li.addEventListener('click', function () {
        selectedLanguages = selectedLanguages.filter(langId => langId !== id);
        li.remove();
        updateHiddenField();
    });
    selectedLanguagesList.appendChild(li);
}

// Sync hidden inputs with selected languages
function updateHiddenField() {
    hiddenSelectedLanguages.innerHTML = ''; // Clear all

    selectedLanguages.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'selected_languages[]';
        input.value = id;
        hiddenSelectedLanguages.appendChild(input);
    });
}


const listItems = selectedLanguagesList.querySelectorAll('li');
listItems.forEach(li => {
    const id = li.dataset.id;
    li.style.cursor = 'pointer';
    li.addEventListener('click', function () {
        selectedLanguages = selectedLanguages.filter(langId => langId != id);
        li.remove();
        updateHiddenField();
    });
    if (!selectedLanguages.includes(String(id))) {
        selectedLanguages.push(String(id));
    }
    updateHiddenField();
});
