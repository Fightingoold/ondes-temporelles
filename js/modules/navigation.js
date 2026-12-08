/**
 * Initialise la navigation et les dialogues
 */
export function init() {
    const burgerBtn = document.getElementById('burger-menu');
    if (burgerBtn) {
        const newBurgerBtn = burgerBtn.cloneNode(true);
        burgerBtn.parentNode.replaceChild(newBurgerBtn, burgerBtn);
        newBurgerBtn.addEventListener('click', basculerMenuMobile);
    }

    const navLinks = document.querySelectorAll('#nav-content a');
    for (const link of navLinks) {
        link.addEventListener('click', fermerMenuSiOuvert);
    }

    initialiserDialogWelcome();
    initialiserDialogCommentaires();
    initialiserProfilToggle();
}

/**
 * Bascule l'affichage du menu mobile
 */
function basculerMenuMobile() {
    const nav = document.getElementById('nav-content');
    const burgerIcon = document.getElementById('burger-icon');
    const closeIcon = document.getElementById('close-icon');
    const header = document.getElementById('main-header');

    nav.classList.toggle('opacity-0');
    nav.classList.toggle('pointer-events-none');
    nav.classList.toggle('scale-110');

    if (header) {
        if (nav.classList.contains('opacity-0')) {
            header.style.backgroundColor = '';
            header.style.backdropFilter = '';
            header.style.borderBottomColor = '';
        } else {
            header.style.backgroundColor = 'transparent';
            header.style.backdropFilter = 'none';
            header.style.borderBottomColor = 'transparent';
        }
    }

    if (burgerIcon) burgerIcon.classList.toggle('hidden');
    if (closeIcon) {
        closeIcon.classList.toggle('hidden');
        if (!closeIcon.classList.contains('hidden')) {
            closeIcon.classList.add('rotate-90');
            setTimeout(function retirerRotationBurger() { 
                closeIcon.classList.remove('rotate-90'); 
            }, 50);
        }
    }
    
    document.body.classList.toggle('overflow-hidden');
}

/**
 * Ferme le menu mobile s'il est ouvert
 */
function fermerMenuSiOuvert() {
    const nav = document.getElementById('nav-content');
    if (nav && !nav.classList.contains('pointer-events-none')) {
        basculerMenuMobile(); 
    }
}

/**
 * Initialise la boîte de dialogue de bienvenue
 */
function initialiserDialogWelcome() {
    const popup = document.getElementById('welcome-popup');
    const closeBtn = document.getElementById('popup-close');

    if (!popup) return;

    if (!sessionStorage.getItem('welcome-dismissed')) {
        popup.showModal();
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function fermerWelcome() {
            popup.close();
            sessionStorage.setItem('welcome-dismissed', 'true');
        });
    }
}

/**
 * Initialise la boîte de dialogue des commentaires
 */
function initialiserDialogCommentaires() {
    const popup = document.getElementById('comments-popup');
    const closeBtn = document.getElementById('comments-close');

    if (!popup) return;

    if (closeBtn) {
        closeBtn.addEventListener('click', function fermerComs() {
            popup.close();
        });
    }

    popup.addEventListener('click', function clicArrierePlan(event) {
        if (event.target === popup) {
            popup.close();
        }
    });
}

/**
 * Initialise le bouton de basculement du formulaire de modification de profil
 */
function initialiserProfilToggle() {
    const btnModifier = document.querySelector('a[href="#modifier"]');
    const sectionModifier = document.getElementById('modifier');

    if (btnModifier && sectionModifier) {
        const newBtn = btnModifier.cloneNode(true);
        btnModifier.parentNode.replaceChild(newBtn, btnModifier);
        
        newBtn.addEventListener('click', function afficherFormModification(event) {
            event.preventDefault();
            sectionModifier.classList.toggle('hidden');
            sectionModifier.scrollIntoView({ behavior: 'smooth' });
        });
    }
}