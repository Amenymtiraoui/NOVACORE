import { Controller } from '@hotwired/stimulus';

/**
 * Les souvenirs qui s'effacent.
 *
 * Chaque œuvre de 2027 à 2046 est voilée tant que le visiteur ne l'a pas
 * restaurée. Une question du quiz porte sur un fait réel de la collection ;
 * une bonne réponse lève le voile de l'œuvre associée.
 *
 * Le contrôleur tient trois états :
 *  - la liste des souvenirs restaurés, mémorisée dans le navigateur ;
 *  - la question affichée, et celles qui ont déjà reçu une réponse ;
 *  - le mode « tout révéler », qui peut venir du quiz lui-même ou du
 *    panneau d'accessibilité du bandeau.
 *
 * Rien n'est caché au lecteur d'écran : le voile est un effet visuel. Le
 * contenu de chaque œuvre reste dans le document et reste lisible.
 */
export default class extends Controller {
    static targets = [
        'quiz',
        'question',
        'reponse',
        'retour',
        'memory',
        'compteur',
        'progression',
        'numero',
        'tout',
    ];

    static values = {
        total: { type: Number, default: 0 },
    };

    connect() {
        this.bonneReponse = this.questionTargets.map((question) =>
            Number.parseInt(question.dataset.bonneReponse, 10),
        );
        this.souvenirs = this.questionTargets.map((question) => question.dataset.souvenir);

        this.restaures = this.lire();
        this.questionsRepondues = new Set();
        this.souvenirs.forEach((souvenir, index) => {
            if (this.restaures.includes(souvenir)) {
                this.questionsRepondues.add(index);
            }
        });

        this.surPreference = this.surPreference.bind(this);
        document.addEventListener('mh:preference', this.surPreference);

        this.surClic = this.surClic.bind(this);
        this.quizTarget.addEventListener('click', this.surClic);

        this.surTouche = this.surTouche.bind(this);
        document.addEventListener('keydown', this.surTouche);

        if (this.hasToutTarget) {
            this.toutTarget.checked = this.voileLeve;
            this.toutTarget.addEventListener('change', this.surClic);
        }

        this.courante = this.premiereQuestionSansReponse();
        this.afficherQuestion(this.courante);
        this.appliquerVoiles();
        this.majCompteur();
    }

    disconnect() {
        document.removeEventListener('mh:preference', this.surPreference);
        document.removeEventListener('keydown', this.surTouche);
        this.quizTarget.removeEventListener('click', this.surClic);
        if (this.hasToutTarget) {
            this.toutTarget.removeEventListener('change', this.surClic);
        }
    }

    // --- État ------------------------------------------------------------

    /** Les souvenirs restaurés, tels qu'enregistrés par le navigateur. */
    lire() {
        try {
            const brut = window.localStorage.getItem('mh.souvenirsRestaures');
            const liste = brut ? JSON.parse(brut) : [];
            return Array.isArray(liste) ? liste.filter((item) => typeof item === 'string') : [];
        } catch (e) {
            return [];
        }
    }

    /** Enregistre les souvenirs restaurés. */
    memoriser() {
        try {
            window.localStorage.setItem('mh.souvenirsRestaures', JSON.stringify(this.restaures));
        } catch (e) {
            /* stockage indisponible : le musée fonctionne sans mémoire */
        }
    }

    /** Le voile global est-il levé ? */
    get voileLeve() {
        return document.documentElement.dataset.souvenirs === 'off';
    }

    // --- Rendu ------------------------------------------------------------

    /** Applique le voile à chaque œuvre, selon ce qui a été restauré. */
    appliquerVoiles() {
        const voileLeve = this.voileLeve;

        this.memoryTargets.forEach((carte) => {
            const slug = carte.dataset.slug;
            const restaure = this.restaures.includes(slug);

            carte.classList.toggle('mh-fuzzy', !voileLeve && !restaure);
            carte.classList.toggle('mh-fuzzy--restored', voileLeve || restaure);

            const badge = carte.querySelector('[data-souvenirs-target="memory-badge"]');
            if (badge) {
                badge.textContent = voileLeve
                    ? 'Souvenir visible'
                    : (restaure ? 'Souvenir restauré' : 'Souvenir voilé');
            }
        });
    }

    /** Met à jour le compteur et la barre de progression. */
    majCompteur() {
        const restaures = this.restaures.length;

        if (this.hasCompteurTarget) {
            if (this.voileLeve) {
                this.compteurTarget.textContent =
                    'Le voile du musée est désactivé : les dix-huit souvenirs sont visibles.';
            } else if (0 === restaures) {
                this.compteurTarget.textContent = 'Aucun souvenir restauré pour l\'instant.';
            } else if (this.totalValue > 0 && restaures >= this.totalValue) {
                this.compteurTarget.textContent =
                    `Les ${this.totalValue} souvenirs sont restaurés. Le musée vous remercie.`;
            } else {
                const pluriel = restaures > 1 ? 's' : '';
                this.compteurTarget.textContent =
                    `${restaures} souvenir${pluriel} restauré${pluriel} sur ${this.totalValue}.`;
            }
        }

        if (this.hasProgressionTarget) {
            this.progressionTarget.value = this.voileLeve ? this.totalValue : restaures;
            this.progressionTarget.textContent =
                `${this.voileLeve ? this.totalValue : restaures} sur ${this.totalValue}`;
        }
    }

    /** Affiche la question demandée ; aucune si l'index est vide. */
    afficherQuestion(index) {
        this.courante = Number.isInteger(index) ? index : null;

        this.questionTargets.forEach((question, position) => {
            const active = position === this.courante;
            question.hidden = !active;
            if (active) {
                question.dataset.active = '1';
            } else {
                delete question.dataset.active;
            }
        });

        if (this.hasNumeroTarget) {
            this.numeroTarget.textContent = null === this.courante
                ? `Quiz terminé : ${this.totalValue} questions, ${this.totalValue} souvenirs.`
                : `Question ${this.courante + 1} sur ${this.totalValue}`;
        }

        // Le texte lu à voix haute suit la question affichée.
        const texte = this.quizTarget.querySelector('[data-lecture-target="texte"]');
        if (texte) {
            if (null === this.courante) {
                texte.textContent = this.hasNumeroTarget ? this.numeroTarget.textContent.trim() : '';
            } else {
                const titre = this.questionTargets[this.courante].querySelector('.mh-quiz__question');
                texte.textContent = titre ? titre.textContent.trim() : '';
            }
        }
    }

    /** La première question qui n'a pas encore reçu de réponse. */
    premiereQuestionSansReponse() {
        for (let index = 0; index < this.questionTargets.length; index += 1) {
            if (!this.questionsRepondues.has(index)) {
                return index;
            }
        }
        return null;
    }

    /** La première question sans réponse qui suit la question donnée. */
    questionSuivante(index) {
        for (let position = index + 1; position < this.questionTargets.length; position += 1) {
            if (!this.questionsRepondues.has(position)) {
                return position;
            }
        }
        return null;
    }

    // --- Actions ----------------------------------------------------------

    /** Un clic sur une réponse, ou sur la case « tout révéler ». */
    surClic(event) {
        const reponse = event.target.closest('[data-souvenirs-target="reponse"]');
        if (reponse) {
            const question = reponse.closest('[data-souvenirs-target="question"]');
            const index = this.questionTargets.indexOf(question);
            if (index >= 0) {
                this.repondre(reponse, index);
            }
            return;
        }

        if (this.hasToutTarget && event.target === this.toutTarget) {
            this.revelerTout(this.toutTarget.checked);
        }
    }

    /** Les raccourcis clavier du quiz : A, B, C, D ou 1, 2, 3, 4. */
    surTouche(event) {
        if (event.ctrlKey || event.altKey || event.metaKey) {
            return;
        }

        const cible = event.target;
        if (cible && ['INPUT', 'TEXTAREA', 'SELECT'].includes(cible.tagName)) {
            return;
        }

        const touche = event.key.toLowerCase();
        let index = -1;

        if (touche >= 'a' && touche <= 'd') {
            index = touche.charCodeAt(0) - 97;
        } else if (touche >= '1' && touche <= '4') {
            index = Number.parseInt(touche, 10) - 1;
        }

        if (index < 0 || null === this.courante) {
            return;
        }

        const question = this.questionTargets[this.courante];
        if (question.hidden) {
            return;
        }

        const reponse = question.querySelectorAll('[data-souvenirs-target="reponse"]')[index];
        if (!reponse) {
            return;
        }

        event.preventDefault();
        this.repondre(reponse, this.courante);
    }

    /** Traite la réponse donnée à une question. */
    repondre(bouton, indexQuestion) {
        if (this.questionsRepondues.has(indexQuestion)) {
            return;
        }

        const question = this.questionTargets[indexQuestion];
        const choisie = Number.parseInt(bouton.dataset.index, 10);
        const bonne = this.bonneReponse[indexQuestion];
        const retour = question.querySelector('[data-souvenirs-target="retour"]');

        if (choisie !== bonne) {
            bouton.classList.add('mh-quiz__reponse--faux');
            if (retour) {
                retour.className = 'mh-quiz__retour mh-quiz__retour--faux';
                retour.textContent =
                    'Pas encore. Reprenez la question : la réponse se trouve dans la collection.';
            }
            return;
        }

        // Bonne réponse : le voile se lève.
        this.questionsRepondues.add(indexQuestion);
        bouton.classList.add('mh-quiz__reponse--juste');

        const souvenir = this.souvenirs[indexQuestion];
        if (!this.restaures.includes(souvenir)) {
            this.restaures.push(souvenir);
        }
        this.memoriser();
        this.appliquerVoiles();
        this.majCompteur();

        const suivante = this.questionSuivante(indexQuestion);

        if (retour) {
            const explication = question.dataset.explication ?? '';
            retour.className = 'mh-quiz__retour mh-quiz__retour--juste';
            retour.replaceChildren();

            const texte = document.createElement('p');
            texte.className = 'mh-quiz__explication';
            texte.textContent = explication;
            retour.appendChild(texte);

            const boutonSuivant = document.createElement('button');
            boutonSuivant.type = 'button';
            boutonSuivant.className = 'mh-btn mh-btn--primary mh-btn--sm';
            boutonSuivant.textContent = null === suivante
                ? 'Voir les souvenirs restaurés'
                : 'Question suivante';
            boutonSuivant.addEventListener('click', () => {
                this.afficherQuestion(suivante);
                if (null !== suivante) {
                    const premiere = this.questionTargets[suivante]
                        .querySelector('[data-souvenirs-target="reponse"]');
                    if (premiere) {
                        premiere.focus();
                    }
                } else {
                    this.annonceFin();
                }
            });
            retour.appendChild(boutonSuivant);
            boutonSuivant.focus();
        }

        if (null === suivante) {
            this.annonceFin();
        }
    }

    /** Message de fin du quiz. */
    annonceFin() {
        if (this.hasCompteurTarget) {
            this.compteurTarget.textContent =
                `Les ${this.totalValue} souvenirs sont restaurés. Le musée vous remercie.`;
        }
    }

    /** Lève tous les voiles d'un coup. */
    revelerTout(tout) {
        if (tout) {
            this.questionTargets.forEach((question, index) => this.questionsRepondues.add(index));
            this.restaures = this.souvenirs.slice();
            this.memoriser();
            this.afficherQuestion(null);
        }

        this.appliquerVoiles();
        this.majCompteur();
    }

    /** Réagit aux réglages du panneau d'accessibilité. */
    surPreference(event) {
        if (!event.detail || 'souvenirs' !== event.detail.key) {
            return;
        }

        if (this.hasToutTarget) {
            this.toutTarget.checked = 'off' === event.detail.value;
        }

        this.appliquerVoiles();
        this.majCompteur();
    }
}
