import { init as initNav } from './modules/navigation.js';
import { init as initPlayer, jouerRadio } from './modules/player.js';
import { init as initSearch, appliquerFiltreEnAttente, positionnerEtiquettes, rafraichirFiltresStyleEpoque } from './modules/search.js';
import { init as initValidation } from './modules/validation.js';
import { fetchEpoqueData, requestRadioApi } from './modules/api.js';

/**
 * Initialise tous les modules de l'application
 */
function init() {
    initNav();
    initPlayer();
    initSearch();
    initValidation();

    const slider = document.getElementById('epoch-slider');
    if (slider) {
        slider.addEventListener('input', gererChangementEpoque);
    }

    initialiserBoutonsRadios();
    positionnerEtiquettes();
    rafraichirFiltresStyleEpoque();
}

document.addEventListener('DOMContentLoaded', init);

/**
 * Gère le changement d'époque via le slider temporel
 * @param {Event} event - Événement d'entrée du slider
 */
async function gererChangementEpoque(event) {
    const annee = event.target.value;
    event.target.setAttribute('aria-valuetext', 'Années ' + annee);
    
    const labels = document.querySelectorAll('#epoch-labels [data-annee]');
    for (const label of labels) {
        const tick = label.querySelector('span:first-child');
        if (!tick) continue;
        const isActive = parseInt(label.dataset.annee) === parseInt(annee);
        
        if (isActive) {
            tick.classList.remove('bg-gray-600');
            tick.classList.add('bg-orange-500', 'scale-y-150');
        } else {
            tick.classList.remove('bg-orange-500', 'scale-y-150');
            tick.classList.add('bg-gray-600');
        }
    }

    try {
        const data = await fetchEpoqueData(annee);
        if (!data) return;

        document.body.style.backgroundImage = `linear-gradient(rgba(18, 18, 18, 0.75), rgba(18, 18, 18, 0.9)), url('img/fonds/${data.image}')`;
        
        const titreEpoque = document.getElementById('titre-epoque');
        const descEpoque = document.getElementById('desc-epoque');
        if (titreEpoque) titreEpoque.innerText = data.nom;
        if (descEpoque) descEpoque.innerText = data.description;

        const gridContainer = document.querySelector('main section.grid');
        if (gridContainer) {
            gridContainer.innerHTML = "";
            if (data.radios.length === 0) {
                gridContainer.innerHTML = `<p class="text-gray-500 italic col-span-full text-center py-12">Aucune station disponible pour cette décennie.</p>`;
            } else {
                for (const radio of data.radios) {
                    const radioNomEscaped = radio.nom.replace(/"/g, '&quot;');
                    const radioStyleEscaped = radio.style.replace(/"/g, '&quot;');
                    
                    const likeColorClass = radio.is_liked ? 'text-red-500' : 'text-gray-400';
                    const likeFill = radio.is_liked ? 'currentColor' : 'none';

                    const article = document.createElement('article');
                    article.className = "group bg-white/5 rounded-2xl md:rounded-3xl overflow-hidden border border-white/5 transition-all duration-300";
                    article.setAttribute('data-style', radio.style);
                    article.setAttribute('data-nom', radio.nom);

                    article.innerHTML = `
                        <div class="relative aspect-square overflow-hidden bg-black">
                            <img src="img/radios/${radio.image}?v=${Date.now()}" alt="${radioNomEscaped}" class="w-full h-full object-cover md:opacity-70 md:group-hover:opacity-100 md:group-hover:scale-105 transition duration-700">
                            <button class="btn-jouer absolute bottom-3 right-3 flex items-center justify-center bg-orange-500 text-black w-12 h-12 md:w-16 md:h-16 rounded-full shadow-2xl active:scale-90 transition-transform z-10"
                                    data-id="${radio.id_radio}" data-url="${radio.url}" data-nom="${radioNomEscaped}" data-img="img/radios/${radio.image}">
                                <svg aria-hidden="true" class="w-6 h-6 md:w-8 md:h-8 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </button>
                        </div>
                        <div class="p-4 flex flex-col justify-between gap-3">
                            <div class="truncate">
                                <h4 class="font-bold text-sm md:text-base truncate mb-0.5">${radio.nom}</h4>
                                <p class="text-orange-500 text-xs uppercase tracking-widest font-bold truncate">${radio.style}</p>
                            </div>
                            <div class="flex items-center gap-4 pt-3 border-t border-white/5">
                                <button class="btn-like flex items-center gap-1.5 text-gray-400 active:scale-90 transition text-xs font-bold" data-id="${radio.id_radio}">
                                    <svg aria-hidden="true" class="like-icon w-5 h-5 transition-colors duration-300 ${likeColorClass} hover:text-red-500" fill="${likeFill}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    <span class="like-count">${radio.likes_count}</span>
                                </button>
                                <button class="btn-details text-gray-400 hover:text-white active:scale-90 transition" 
                                        data-id="${radio.id_radio}" data-nom="${radioNomEscaped}" data-img="img/radios/${radio.image}" data-style="${radioStyleEscaped}">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                </button>
                            </div>
                        </div>
                    `;
                    gridContainer.appendChild(article);
                }
            }
            rafraichirFiltresStyleEpoque();
            appliquerFiltreEnAttente(); 
        }
    } catch (err) {
        console.error(err);
    }
}

/**
 * Initialise les écouteurs d'événements pour les boutons de radios
 */
function initialiserBoutonsRadios() {
    document.addEventListener('click', gererInteractionsRadios);
}

/**
 * Construit le HTML d'un commentaire à afficher
 * @param {Object} c - Objet commentaire contenant pseudo, contenu, date, etc.
 * @returns {string} HTML du commentaire
 */
function construireHtmlCommentaire(c) {
    const avatar = c.photo_profil ? `img/avatars/${c.photo_profil}` : null;
    const avatarHtml = avatar 
        ? `<img src="${avatar}" alt="Avatar" class="w-full h-full object-cover">` 
        : `<span class="text-orange-500 font-bold text-xs uppercase">${c.pseudo.charAt(0)}</span>`;

    const labelDate = c.nouvel_ajout ? `<span class="text-orange-500/50 font-bold ml-2 uppercase tracking-widest text-xs">À l'instant</span>` : `<span class="text-gray-600 font-normal ml-2">${c.date_creation}</span>`;

    return `
    <div class="bg-white/5 p-4 rounded-2xl border border-white/5 flex items-start gap-4 mb-3">
        <div class="w-8 h-8 rounded-full bg-black/50 border border-white/10 flex-shrink-0 overflow-hidden flex items-center justify-center">
            ${avatarHtml}
        </div>
        <div class="flex-1">
            <p class="text-xs font-black text-orange-400 mb-1">${c.pseudo} ${labelDate}</p>
            <p class="text-sm text-gray-200 leading-relaxed">${c.contenu}</p>
        </div>
    </div>`;
}

/**
 * Gère les interactions utilisateur avec les boutons des radios (play, like, détails, commentaires)
 * @param {Event} event - Événement de clic
 */
async function gererInteractionsRadios(event) {
    const btnJouer = event.target.closest('.btn-jouer');
    if (btnJouer) {
        event.preventDefault();
        jouerRadio(btnJouer.getAttribute('data-url'), btnJouer.getAttribute('data-nom'), btnJouer.getAttribute('data-img'));
        return;
    }

    const btnLike = event.target.closest('.btn-like');
    if (btnLike) {
        event.preventDefault();
        const idRadio = btnLike.getAttribute('data-id');
        const countEl = btnLike.querySelector('.like-count');
        const iconEl = btnLike.querySelector('.like-icon');
        
        try {
            const res = await requestRadioApi('toggle_like', idRadio);
            if (countEl) countEl.innerText = res.total;
            if (iconEl) {
                const article = btnLike.closest('article');
                const grid = article ? article.parentElement : null;

                if (res.liked === true) {
                    iconEl.classList.add('text-red-500');
                    iconEl.classList.remove('text-gray-400');
                    iconEl.setAttribute('fill', 'currentColor');
                    if (grid && article) {
                        article.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
                        article.style.transform = 'scale(0.95)';
                        article.style.opacity = '0.5';
                        setTimeout(function remonterEnTete() {
                            grid.prepend(article);
                            article.style.transform = 'scale(1)';
                            article.style.opacity = '1';
                        }, 300);
                    }
                } else {
                    iconEl.classList.remove('text-red-500');
                    iconEl.classList.add('text-gray-400');
                    iconEl.setAttribute('fill', 'none');
                    if (grid && article) {
                        article.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
                        article.style.transform = 'scale(0.95)';
                        article.style.opacity = '0.5';
                        setTimeout(function descendreEnBas() {
                            grid.appendChild(article);
                            article.style.transform = 'scale(1)';
                            article.style.opacity = '1';
                        }, 300);
                    }
                }
            }
        } catch (err) { alert(err.message); }
        return;
    }

    const btnDetails = event.target.closest('.btn-details');
    if (btnDetails) {
        event.preventDefault();
        const idRadio = btnDetails.getAttribute('data-id');
        const popupCom = document.getElementById('comments-popup');
        if (popupCom) {
            document.getElementById('cp-nom').innerText = btnDetails.getAttribute('data-nom');
            document.getElementById('cp-style').innerText = btnDetails.getAttribute('data-style');
            document.getElementById('cp-img').src = btnDetails.getAttribute('data-img');
            document.getElementById('cp-submit').setAttribute('data-id', idRadio);

            try {
                const data = await requestRadioApi('get_data', idRadio);
                const listEl = document.getElementById('cp-list');
                if (listEl) {
                    if (data.commentaires.length === 0) {
                        listEl.innerHTML = `<p id="cp-empty" class="text-gray-600 text-xs uppercase tracking-widest text-center py-8">Aucun commentaire pour l'instant.</p>`;
                    } else {
                        let html = "";
                        for (const c of data.commentaires) {
                            html += construireHtmlCommentaire(c);
                        }
                        listEl.innerHTML = html;
                    }
                }
            } catch (err) { console.error(err); }
            popupCom.showModal(); 
        }
        return;
    }

    const btnSubmitCom = event.target.closest('#cp-submit');
    if (btnSubmitCom) {
        event.preventDefault();
        const idRadio = btnSubmitCom.getAttribute('data-id');
        const inputEl = document.getElementById('cp-input');
        const contenu = inputEl ? inputEl.value.trim() : '';

        if (!contenu) return;

        try {
            const res = await requestRadioApi('ajouter_commentaire', idRadio, { contenu: contenu });
            if (res.success) {
                inputEl.value = '';
                const listEl = document.getElementById('cp-list');
                const emptyMsg = document.getElementById('cp-empty');
                if (emptyMsg) emptyMsg.remove(); 

                res.nouvel_ajout = true;
                const htmlNouveauCom = construireHtmlCommentaire(res);
                
                listEl.insertAdjacentHTML('afterbegin', htmlNouveauCom);
                listEl.scrollTop = 0;
            }
        } catch (err) { console.error(err); }
        return;
    }
}

document.addEventListener('click', gererClicNavigationSPA);
window.addEventListener('popstate', gererRetourArriere);

/**
 * Gère la navigation SPA (Single Page Application)
 * @param {Event} event - Événement de clic
 */
function gererClicNavigationSPA(event) {
    const lienProfilRadio = event.target.closest('.lien-jouer-profil');
    if (lienProfilRadio) {
        jouerRadio(lienProfilRadio.getAttribute('data-url'), lienProfilRadio.getAttribute('data-nom'), lienProfilRadio.getAttribute('data-img'));
    }

    const link = event.target.closest('a');
    if (!link) return;

    const href = link.getAttribute('href');
    if (!href || href.startsWith('http') || href.startsWith('#') || href.includes('deconnexion') || href.includes('supprimer')) {
        return;
    }

    event.preventDefault();
    window.history.pushState({}, '', href);
    chargerNouvellePage(href);
}

/**
 * Gère le bouton retour du navigateur
 */
function gererRetourArriere() {
    chargerNouvellePage(window.location.href);
}

/**
 * Charge une nouvelle page en mode SPA sans rechargement complet
 * @param {string} url - L'URL de la page à charger
 */
async function chargerNouvellePage(url) {
    try {
        const currentBg = document.body.style.backgroundImage;

        const response = await fetch(url);
        const html = await response.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        const currentMain = document.querySelector('main');
        const newMain = doc.querySelector('main');
        if(currentMain && newMain) {
            currentMain.innerHTML = newMain.innerHTML;
            currentMain.className = newMain.className; 
        }

        const currentHeader = document.querySelector('header');
        const newHeader = doc.querySelector('header');
        if(currentHeader && newHeader) {
            currentHeader.innerHTML = newHeader.innerHTML;
            currentHeader.className = newHeader.className;
        }

        document.body.className = doc.body.className;
        document.body.style.backgroundImage = currentBg || doc.body.style.backgroundImage;
        
        document.body.classList.remove('overflow-hidden');
        document.documentElement.classList.remove('overflow-hidden');
        
        document.title = doc.title;
        init();
    } catch (err) {
        window.location.href = url;
    }
}