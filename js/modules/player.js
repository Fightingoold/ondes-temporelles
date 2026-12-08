/**
 * État global du lecteur audio
 * @type {Object}
 */
export const playerState = {
    audio: null,
    url: null,
    nom: null,
    img: null
};

/**
 * Initialise le lecteur audio et attache les événements
 */
export function init() {
    playerState.audio = document.getElementById('main-audio-player');
    const masterBtn = document.getElementById('master-play-pause');
    const volumeSlider = document.getElementById('volume-slider');

    if (playerState.audio && masterBtn) {
        if (volumeSlider) playerState.audio.volume = volumeSlider.value;
        masterBtn.addEventListener('click', basculerLecturePrincipale);
        if (volumeSlider) {
            volumeSlider.addEventListener('input', changerVolumePrincipal);
        }
    }
}

/**
 * Bascule entre la lecture et la pause du lecteur principal
 */
function basculerLecturePrincipale() {
    const playIcon = document.getElementById('play-icon');
    if (!playerState.url) return;
    if (playerState.audio.paused) {
        playerState.audio.play().catch(function gestionErreurPlay(err) {
            console.error(err);
        });
        if (playIcon) playIcon.innerText = '⏸';
    } else {
        playerState.audio.pause();
        if (playIcon) playIcon.innerText = '▶';
    }
}

/**
 * Met à jour le volume du lecteur principal
 * @param {Event} event - L'événement d'entrée du slider de volume
 */
function changerVolumePrincipal(event) {
    if (playerState.audio) {
        playerState.audio.volume = event.target.value;
    }
}

/**
 * Lance la lecture d'une radio donnée
 * @param {string} url - L'URL du flux audio
 * @param {string} nom - Le nom de la radio
 * @param {string} img - L'URL de l'image de la radio
 */
export function jouerRadio(url, nom, img) {
    const audio = playerState.audio;
    const currentRadioName = document.getElementById('current-radio-name');
    const playerMiniImg = document.getElementById('player-mini-img');
    const playerPlaceholder = document.getElementById('player-placeholder');
    const playIcon = document.getElementById('play-icon');

    if (!audio) return;

    playerState.url = url;
    playerState.nom = nom;
    playerState.img = img;

    audio.src = url;
    audio.load();
    audio.play()
        .then(function validerLecture() {
            if (playIcon) playIcon.innerText = '⏸';
        })
        .catch(function erreurLecture(err) {
            console.error("Erreur audio:", err);
        });

    if (currentRadioName) currentRadioName.innerText = nom;
    if (playerMiniImg && img) {
        playerMiniImg.src = img;
        playerMiniImg.classList.remove('hidden');
        if (playerPlaceholder) playerPlaceholder.classList.add('hidden');
    }
}