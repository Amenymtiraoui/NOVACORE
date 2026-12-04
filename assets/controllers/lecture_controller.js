import { Controller } from '@hotwired/stimulus';

/**
 * Lecture audio d'une fiche d'œuvre.
 *
 * Utilise la synthèse vocale du navigateur (Web Speech API) : aucune donnée
 * ne quitte la machine du visiteur. Le bouton bascule entre « Écouter la
 * fiche » et « Arrêter la lecture », et un message `role="status"` annonce
 * l'état aux lecteurs d'écran.
 *
 * Si le navigateur ne prend pas en charge la synthèse vocale, le bouton
 * reste visible mais désactivé, et le motif est expliqué.
 */
export default class extends Controller {
    static targets = ['bouton', 'texte', 'statut'];

    connect() {
        this.enCours = false;
        const libelle = this.boutonTarget.querySelector('[data-lecture-libelle]');
        this.libelleInitial = libelle ? libelle.textContent.trim() : 'Écouter la fiche';

        if (!('speechSynthesis' in window) || typeof window.SpeechSynthesisUtterance === 'undefined') {
            this.boutonTarget.disabled = true;
            this.annoncer('La synthèse vocale n’est pas disponible dans ce navigateur.');
        }
    }

    disconnect() {
        this.stop();
    }

    /** Action du bouton : bascule entre lecture et arrêt. */
    toggle() {
        this.enCours ? this.stop() : this.lire();
    }

    /** Démarre la lecture du texte de la fiche. */
    lire() {
        const texte = this.texteTarget.textContent.trim();
        if (!texte) {
            return;
        }

        window.speechSynthesis.cancel();

        const enonce = new SpeechSynthesisUtterance(texte);
        enonce.lang = 'fr-FR';
        enonce.rate = 0.95;
        enonce.pitch = 1;

        enonce.onend = () => {
            this.enCours = false;
            this.majBouton();
        };

        enonce.onerror = () => {
            this.enCours = false;
            this.majBouton();
        };

        window.speechSynthesis.speak(enonce);

        this.enCours = true;
        this.majBouton();
    }

    /** Interrompt la lecture en cours. */
    stop() {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }

        this.enCours = false;
        this.majBouton();
    }

    /** Met à jour le libellé et l'état ARIA du bouton. */
    majBouton() {
        this.boutonTarget.setAttribute('aria-pressed', this.enCours ? 'true' : 'false');

        const libelle = this.boutonTarget.querySelector('[data-lecture-libelle]');
        if (libelle) {
            libelle.textContent = this.enCours ? 'Arrêter la lecture' : this.libelleInitial;
        }

        this.annoncer(this.enCours ? 'Lecture en cours.' : 'Lecture arrêtée.');
    }

    /** Publie un message dans la zone `role="status"`. */
    annoncer(message) {
        if (this.hasStatutTarget) {
            this.statutTarget.textContent = message;
        }
    }
}
