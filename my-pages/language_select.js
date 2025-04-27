// Available languages are injected into the page via PHP
const languageInput = document.getElementById('language_input');
const selectedLanguagesList = document.getElementById('selected_languages_list');
const hiddenSelectedLanguages = document.getElementById('selected_languages_ids');

let selectedLanguages = [];

languageInput.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const match = availableLanguages.find(lang => lang.name.toLowerCase() === query);

    if (match && !selectedLanguages.includes(match.id)) {
        selectedLanguages.push(match.id);
        addSelectedLanguage(match.name, match.id);
        this.value = '';
        updateHiddenField();
    }
});

function addSelectedLanguage(name, id) {
    const li = document.createElement('li');
    li.textContent = name;
    li.dataset.id = id;
    li.style.cursor = 'pointer';
    li.addEventListener('click', function() {
        selectedLanguages = selectedLanguages.filter(langId => langId != id);
        li.remove();
        updateHiddenField();
    });
    selectedLanguagesList.appendChild(li);
}

function updateHiddenField() {
    // Clear all hidden inputs
    hiddenSelectedLanguages.innerHTML = '';

    // Add hidden inputs for each selected language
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
    li.addEventListener('click', function() {
        selectedLanguages = selectedLanguages.filter(langId => langId != id);
        li.remove();
        updateHiddenField();
    });
    if (!selectedLanguages.includes(id)) {
        selectedLanguages.push(id);
    }
    updateHiddenField();
});
