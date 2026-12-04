import { Controller } from '@hotwired/stimulus';

/**
 * Barre d'accessibilité du musée.
 *
 * Gère quatre préférences persistées dans le localStorage :
 *  - la taille du texte        (data-font-scale : s | m | l | xl)
 *  - le contraste élevé        (data-contrast  : normal | high)
 *  - la réduction des animations(data-motion     : full  | reduced)
 *  - l'activation des souvenirs (data-souvenirs  : on | off)
 *
 * Le choix est appliqué sur <html> avant le premier rendu via assets/styles/app.css
 * et un script inline, pour éviter le flash de style au chargement.
 */
export default class extends Controller {
    static values = {
        scale: { type: String, default: 'm' },
        contrast: { type: String, default: 'normal' },
        motion: { type: String, default: 'full' },
        souvenirs: { type: String, default: 'on' },
    };

    connect() {
        this.applyAll();
        this.syncButtons();
    }

    /** Racine du document : porte les attributs data-* lus par la feuille de style. */
    get root() {
        return document.documentElement;
    }

    /** Applique une preference et la memorise. */
    apply(key, value) {
        const root = this.root;
        root.dataset[key] = value;

        try {
            window.localStorage.setItem(`mh.${key}`, value);
        } catch (e) {
            /* mode prive / stockage indisponible : on continue sans memoire */
        }

        this.dispatch('mh:preference', { prefix: false, detail: { key, value } });
        this.syncButtons();
    }

    applyAll() {
        const root = this.root;
        const saved = {
            fontScale: this.read('fontScale') || 'm',
            contrast: this.read('contrast') || 'normal',
            motion: this.read('motion') || 'full',
            souvenirs: this.read('souvenirs') || 'on',
        };

        root.dataset.fontScale = saved.fontScale;
        root.dataset.contrast = saved.contrast;
        root.dataset.motion = saved.motion;
        root.dataset.souvenirs = saved.souvenirs;

        // Le mouvement reduit peut aussi venir du systeme : on respecte toujours
        // la preference systeme, meme si l'utilisateur a choisi "full".
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) {
            root.dataset.motion = 'reduced';
        }
    }

    read(key) {
        try {
            return window.localStorage.getItem(`mh.${key}`);
        } catch (e) {
            return null;
        }
    }

    syncButtons() {
        const root = this.root;
        this.element.querySelectorAll('[data-a11y-option]').forEach((button) => {
            const key = button.dataset.a11yOption;
            const value = button.dataset.a11yValue;
            const active = root.dataset[key] === value;
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    // --- Actions des boutons (data-action="a11y-<cle>-<valeur>") ---

    setFontScale(event) {
        event.preventDefault();
        this.apply('fontScale', event.currentTarget.dataset.a11yValue);
    }

    setContrast(event) {
        event.preventDefault();
        this.apply('contrast', event.currentTarget.dataset.a11yValue);
    }

    setMotion(event) {
        event.preventDefault();
        this.apply('motion', event.currentTarget.dataset.a11yValue);
    }

    setSouvenirs(event) {
        event.preventDefault();
        this.apply('souvenirs', event.currentTarget.dataset.a11yValue);
    }
}
