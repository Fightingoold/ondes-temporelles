import { fetchAllStyles } from './api.js';

let globalStyles = [];
let styleToFilterAfterLoad = null;

/**
 * Initialise le module de recherche et charge les styles
 */
export async function init() {
    const searchInput = document.getElementById('search-input');
    if (!searchInput) return;

    if (globalStyles.length === 0) {
        try { globalStyles = await fetchAllStyles(); } catch(e) { console.error(e); }
    }

    const newSearchInput = searchInput.cloneNode(true);
    searchInput.parentNode.replaceChild(newSearchInput, searchInput);

    newSearchInput.addEventListener('input', gererSaisieRecherche);
    document.addEventListener('click', gererClicExterieurRecherche);
    
    window.addEventListener('resize', positionnerEtiquettes);
}

/**
 * Gère la saisie dans le champ de recherche et filtre les résultats
 * @param {Event} event - L'événement de saisie
 */
function gererSaisieRecherche(event) {
    const inputField = event.target;
    const query = inputField.value.toLowerCase().trim();
    const suggestionsList = document.getElementById('search-suggestions');
    const noResultsMsg = document.getElementById('no-results');
    
    if (query === "") {
        if (suggestionsList) suggestionsList.classList.add('hidden');
        filtrerParStyleExact("");
        return;
    }

    const matches = globalStyles.filter(function filtrerStyleGlobal(item) {
        return item.style.toLowerCase().includes(query) || item.epoque_nom.toLowerCase().includes(query);
    });

    if (suggestionsList) {
        if (matches.length > 0) {
            suggestionsList.innerHTML = "";
            for (const match of matches) {
                const li = document.createElement('li');
                li.className = "px-5 py-3 text-sm text-gray-300 hover:bg-orange-500 hover:text-black cursor-pointer transition flex justify-between items-center";
                li.innerHTML = `<span class="font-bold uppercase tracking-wider">${match.style}</span> <span class="text-[10px] opacity-70 bg-black/20 px-2 py-1 rounded-full whitespace-nowrap ml-2">${match.epoque_nom}</span>`;
                
                li.addEventListener('click', function appliquerSuggestion() {
                    inputField.value = match.style;
                    suggestionsList.classList.add('hidden');
                    
                    const slider = document.getElementById('epoch-slider');
                    if (slider && parseInt(slider.value) !== parseInt(match.annee)) {
                        slider.value = match.annee;
                        styleToFilterAfterLoad = match.style; 
                        slider.dispatchEvent(new Event('input')); 
                    } else {
                        filtrerParStyleExact(match.style);
                    }
                });
                suggestionsList.appendChild(li);
            }
            suggestionsList.classList.remove('hidden');
        } else {
            suggestionsList.classList.add('hidden');
        }
    }
    
    let compteurResultats = 0;
    const articlesRadio = document.querySelectorAll('article[data-style]');
    for (const article of articlesRadio) {
        const nom = article.getAttribute('data-nom')?.toLowerCase() || "";
        const style = article.getAttribute('data-style')?.toLowerCase() || "";
        
        if (nom.includes(query) || style.includes(query)) {
            article.style.display = '';
            compteurResultats++;
        } else {
            article.style.display = 'none';
        }
    }

    if (noResultsMsg) {
        if (compteurResultats === 0) {
            noResultsMsg.classList.remove('hidden');
        } else {
            noResultsMsg.classList.add('hidden');
        }
    }
}

/**
 * Ferme les suggestions de recherche au clic en dehors
 * @param {Event} event - L'événement de clic
 */
function gererClicExterieurRecherche(event) {
    const suggestionsList = document.getElementById('search-suggestions');
    const searchInput = document.getElementById('search-input');
    if (suggestionsList && searchInput && !searchInput.contains(event.target) && !suggestionsList.contains(event.target)) {
        suggestionsList.classList.add('hidden');
    }
}

/**
 * Filtre les radios par style exact
 * @param {string} styleCible - Le style à filtrer
 */
export function filtrerParStyleExact(styleCible) {
    const articlesRadio = document.querySelectorAll('article[data-style]');
    const target = styleCible.toLowerCase().trim();
    let compteur = 0;
    
    for (const article of articlesRadio) {
        const style = article.getAttribute('data-style')?.toLowerCase() || "";
        if (style === target || target === "") {
            article.style.display = '';
            compteur++;
        } else {
            article.style.display = 'none';
        }
    }
    
    const noResultsMsg = document.getElementById('no-results');
    if (noResultsMsg) {
        if (compteur === 0) {
            noResultsMsg.classList.remove('hidden');
        } else {
            noResultsMsg.classList.add('hidden');
        }
    }
}

/**
 * Applique un filtre de style en attente si nécessaire
 */
export function appliquerFiltreEnAttente() {
    if (styleToFilterAfterLoad) {
        const searchInput = document.getElementById('search-input');
        if (searchInput) searchInput.value = styleToFilterAfterLoad;
        filtrerParStyleExact(styleToFilterAfterLoad);
        styleToFilterAfterLoad = null; 
    }
}

/**
 * Rafraîchit les boutons de filtrage des styles pour l'époque actuelle
 */
export function rafraichirFiltresStyleEpoque() {
    const filterContainer = document.getElementById('style-filters');
    const articlesRadio = document.querySelectorAll('article[data-style]');
    if (!filterContainer) return;
    filterContainer.innerHTML = "";

    const stylesVisibles = new Set();
    for (const art of articlesRadio) {
        const st = art.getAttribute('data-style');
        if (st) stylesVisibles.add(st);
    }

    if (stylesVisibles.size === 0) return;

    const btnAll = document.createElement('button');
    btnAll.className = "px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-500 text-black transition active:scale-95";
    btnAll.innerText = "Tous";
    btnAll.addEventListener('click', function resetFiltres() {
        const boutons = filterContainer.querySelectorAll('button');
        for (const b of boutons) {
            b.className = "px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-white/5 text-gray-400 hover:text-white border border-white/5 transition active:scale-95";
        }
        btnAll.className = "px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-500 text-black transition active:scale-95";
        filtrerParStyleExact("");
    });
    filterContainer.appendChild(btnAll);

    for (const style of stylesVisibles) {
        const btn = document.createElement('button');
        btn.className = "px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-white/5 text-gray-400 hover:text-white border border-white/5 transition active:scale-95";
        btn.innerText = style;
        btn.addEventListener('click', function activerFiltre() {
            const boutons = filterContainer.querySelectorAll('button');
            for (const b of boutons) {
                b.className = "px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-white/5 text-gray-400 hover:text-white border border-white/5 transition active:scale-95";
            }
            btn.className = "px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-500 text-black transition active:scale-95";
            filtrerParStyleExact(style);
        });
        filterContainer.appendChild(btn);
    }
}

/**
 * Positionne les étiquettes d'années sur le slider temporel
 */
export function positionnerEtiquettes() {
    const slider = document.getElementById('epoch-slider');
    const labels = document.querySelectorAll('#epoch-labels [data-annee]');
    if (!slider || labels.length === 0) return;

    const min = parseFloat(slider.min);
    const max = parseFloat(slider.max);
    
    const thumbSize = window.innerWidth >= 768 ? 18 : 24; 
    const trackW = slider.offsetWidth;

    for (const label of labels) {
        const step = parseFloat(label.dataset.annee);
        const percent = (step - min) / (max - min);
        const x = percent * (trackW - thumbSize) + (thumbSize / 2);
        label.style.left = x + 'px';
    }
}