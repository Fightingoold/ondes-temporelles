/**
 * Initialise les validations de formulaires et les champs de saisie
 */
export function init() {
    const mdpInput = document.getElementById('mdp') || document.getElementById('nouveau_mdp');
    const confirmInput = document.getElementById('confirm_mdp');

    const toggleMdp = document.getElementById('toggle-mdp');
    if (toggleMdp && mdpInput) {
        toggleMdp.addEventListener('click', basculerAffichageMdp);
    }

    const toggleConfirm = document.getElementById('toggle-confirm');
    if (toggleConfirm && confirmInput) {
        toggleConfirm.addEventListener('click', basculerAffichageConfirmation);
    }

    if (mdpInput) {
        mdpInput.addEventListener('input', validerCriteresMdp);
    }

    if (confirmInput) {
        confirmInput.addEventListener('input', verifierCorrespondanceMdp);
    }

    const forms = document.querySelectorAll('form');
    for (const form of forms) {
        form.addEventListener('submit', validerFormulaireAvantEnvoi);
    }

    const formsDelCom = document.querySelectorAll('.form-delete-com');
    for (const form of formsDelCom) {
        form.addEventListener('submit', confirmerSuppression);
    }

    const btnDelAccount = document.getElementById('btn-supprimer-compte');
    if (btnDelAccount) {
        btnDelAccount.addEventListener('click', confirmerSuppression);
    }

    const avatarInput = document.getElementById('avatar-input');
    if (avatarInput) {
        avatarInput.addEventListener('change', previsualiserAvatar);
    }
}

/**
 * Affiche une prévisualisation de l'avatar téléchargé
 * @param {Event} event - L'événement de changement de fichier
 */
function previsualiserAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function afficherImage(e) {
            const img = document.getElementById('avatar-preview');
            const placeholder = document.getElementById('avatar-placeholder');
            if (img) {
                img.src = e.target.result;
                img.classList.remove('hidden');
            }
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        };
        reader.readAsDataURL(file);
    }
}

/**
 * Bascule la visibilité du mot de passe
 * @param {Event} event - L'événement de clic
 */
function basculerAffichageMdp(event) {
    const mdpInput = document.getElementById('mdp') || document.getElementById('nouveau_mdp');
    const btn = event.target;
    const type = mdpInput.getAttribute('type') === 'password' ? 'text' : 'password';
    mdpInput.setAttribute('type', type);
    btn.innerText = type === 'password' ? 'Voir' : 'Cacher';
    btn.classList.toggle('text-orange-500', type === 'text');
}

/**
 * Bascule la visibilité du champ de confirmation du mot de passe
 * @param {Event} event - L'événement de clic
 */
function basculerAffichageConfirmation(event) {
    const confirmInput = document.getElementById('confirm_mdp');
    const btn = event.target;
    const type = confirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
    confirmInput.setAttribute('type', type);
    btn.innerText = type === 'password' ? 'Voir' : 'Cacher';
    btn.classList.toggle('text-orange-500', type === 'text');
}

/**
 * Valide les critères du mot de passe et met à jour l'UI
 * @param {Event} event - L'événement de saisie
 */
function validerCriteresMdp(event) {
    const val = event.target.value;
    const confirmWrapper = document.getElementById('confirm-wrapper');
    
    if (confirmWrapper) {
        confirmWrapper.classList.toggle('hidden', !val);
    }

    const checks = {
        length: document.getElementById('length'),
        number: document.getElementById('number'),
        upper: document.getElementById('upper')
    };

    if (!val) {
        for (const key in checks) {
            if (Object.prototype.hasOwnProperty.call(checks, key)) {
                if (checks[key]) {
                    checks[key].className = "text-gray-600";
                    checks[key].innerText = '○ ' + checks[key].innerText.replace(/^[●○] /, '');
                }
            }
        }
        return;
    }

    const criteria = {
        length: val.length >= 8,
        number: /[0-9]/.test(val),
        upper: /[A-Z]/.test(val)
    };

    const updateUiState = function mettreAJourUI(element, isOk) {
        if (!element) return;
        element.classList.toggle('text-green-500', isOk);
        element.classList.toggle('text-gray-600', !isOk);
        element.innerText = (isOk ? '● ' : '○ ') + element.innerText.replace(/^[●○] /, '');
    };

    updateUiState(checks.length, criteria.length);
    updateUiState(checks.number, criteria.number);
    updateUiState(checks.upper, criteria.upper);
}

/**
 * Vérifie que le mot de passe et sa confirmation correspondent
 * @param {Event} event - L'événement de saisie
 */
function verifierCorrespondanceMdp(event) {
    const mdpInput = document.getElementById('mdp') || document.getElementById('nouveau_mdp');
    const matchError = document.getElementById('confirm-error');
    const match = event.target.value === mdpInput.value;
    
    if (matchError) {
        matchError.classList.toggle('hidden', match || !event.target.value);
    }
}

/**
 * Valide le formulaire avant l'envoi
 * @param {Event} event - L'événement de soumission
 */
function validerFormulaireAvantEnvoi(event) {
    const mdpInput = document.getElementById('mdp') || document.getElementById('nouveau_mdp');
    const confirmInput = document.getElementById('confirm_mdp');
    const matchError = document.getElementById('confirm-error');

    if (mdpInput && confirmInput && mdpInput.value !== confirmInput.value && mdpInput.value.length > 0) {
        event.preventDefault();
        if (matchError) matchError.classList.remove('hidden');
        alert("Les mots de passe ne correspondent pas. Veuillez vérifier votre saisie.");
    }
}

/**
 * Demande une confirmation avant la suppression d'un élément
 * @param {Event} event - L'événement de clic ou soumission
 */
function confirmerSuppression(event) {
    if (!window.confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Action irréversible.')) {
        event.preventDefault();
    }
}