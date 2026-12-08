/**
 * Récupère les données d'une époque depuis le serveur
 * @param {number} anneeEpoque - L'année de l'époque à récupérer
 * @returns {Promise<Object|null>} Les données de l'époque ou null en cas d'erreur
 */
export async function fetchEpoqueData(anneeEpoque) {
    try {
        const response = await fetch(`index.php?annee=${anneeEpoque}&ajax=1`);
        if (!response.ok) throw new Error("Erreur réseau lors du chargement de l'époque");
        return await response.json();
    } catch (error) {
        console.error("Erreur fetchEpoqueData:", error);
        return null;
    }
}

/**
 * Effectue une requête vers l'API radio
 * @param {string} action - L'action à exécuter
 * @param {number} idRadio - L'ID de la radio
 * @param {Object} extraData - Données supplémentaires à envoyer
 * @returns {Promise<Object>} La réponse du serveur
 * @throws {Error} En cas d'erreur réseau ou serveur
 */
export async function requestRadioApi(action, idRadio, extraData = {}) {
    try {
        const formData = new FormData();
        formData.append('action', action);
        if (idRadio) formData.append('id_radio', idRadio);
        
        for (const key in extraData) {
            if (Object.prototype.hasOwnProperty.call(extraData, key)) {
                formData.append(key, extraData[key]);
            }
        }

        const response = await fetch('api_radio.php', {
            method: 'POST',
            body: formData
        });

        if (!response.ok) {
            let errData = {};
            try { 
                errData = await response.json(); 
            } catch (e) {}
            throw new Error(errData.error || `Erreur serveur (${response.status})`);
        }

        return await response.json();
    } catch (error) {
        console.error(`Erreur requestRadioApi [${action}]:`, error);
        throw error;
    }
}

/**
 * Récupère tous les styles de radio disponibles
 * @returns {Promise<Array>} Liste des styles ou tableau vide en cas d'erreur
 */
export async function fetchAllStyles() {
    try {
        const formData = new FormData();
        formData.append('action', 'search_styles');
        const response = await fetch('api_radio.php', { method: 'POST', body: formData });
        if (!response.ok) throw new Error("Erreur récupération des styles");
        return await response.json();
    } catch (error) {
        console.error("Erreur fetchAllStyles:", error);
        return [];
    }
}