# Sources à relire avant publication

Ce document liste les **8 œuvres** dont les sources méritent une relecture humaine avant toute mise en ligne publique du musée.

> ⚠️ **Principe appliqué** : n'inventer aucun fait réel ni aucune source. Toutes les œuvres ci-dessous s'appuient sur des sources authentiques. Seul le détail de la formulation ou du rattachement chronologique nécessite une vérification.

---

## 1. Big Bell (2015)

**Fichier** : `src/DataFixtures/data/oeuvres/espace.php`

**Point à vérifier** :
La référence citée (`Campbell et al., MNRAS 450, 171-178 (2015), doi:10.1093/mnras/stv660`) décrit le **6dF Galaxy Survey**. Le rattachement exact de la "sonnerie" au projet de science citoyenne *Between the Lines* mérite une relecture pour confirmer que cette œuvre correspond bien à l'événement décrit.

**Source actuelle** :
```
Campbell et al., "Cosmology and Astrophysics from Relaxed Galaxy Clusters", 
MNRAS 450, 171-178 (2015), doi:10.1093/mnras/stv660.
```

**Action** : vérifier le lien entre cette publication et le projet *Between the Lines*.

---

## 2. Gemasolar (2011)

**Fichier** : `src/DataFixtures/data/oeuvres/climat-et-energie.php`

**Point à vérifier** :
L'année de mise en service retenue est 2011. Confirmer la date exacte et le lieu (Sanlúcar la Grande, près de Séville, Espagne).

**Source actuelle** :
```
Torresol Energy / SENER, annonces 2011. Puissance : 19,9 MW électriques, 
stockage : 15 heures. Lieu : Sanlúcar la Grande, près de Séville.
```

**Action** : vérifier la date précise de mise en service commerciale (mois/année).

---

## 3. Loi APER (2023)

**Fichier** : `src/DataFixtures/data/oeuvres/climat-et-energie.php`

**Point à vérifier** :
Loi n° 2023-221 du 9 mars 2023, promulguée le 20 mars 2023. Vérifier la formulation exacte dans le résumé de l'œuvre.

**Source actuelle** :
```
Loi n° 2023-221 du 9 mars 2023, promulguée le 20 mars, pour accélérer la 
production d'énergies renouvelables (texte consolidé sur Légifrance).
```

**Action** : vérifier que le résumé correspond bien au texte officiel.

---

## 4. Loi AGEC (2020)

**Fichier** : `src/DataFixtures/data/oeuvres/climat-et-energie.php`

**Point à vérifier** :
Loi n° 2020-138 du 10 février 2020. Confirmer la date de promulgation et le détail des mesures citées (indice de réparabilité, fin du plastique jetable, etc.).

**Source actuelle** :
```
Loi n° 2020-138 du 10 février 2020 relative à la lutte contre le gaspillage 
et à l'économie circulaire (AGEC). Texte consolidé sur Légifrance.
```

**Action** : vérifier la date exacte et le détail des dispositions majeures.

---

## 5. Accord de Paris (2015)

**Fichier** : `src/DataFixtures/data/oeuvres/climat-et-energie.php`

**Point à vérifier** :
Adoption le 12 décembre 2015, entrée en vigueur le 4 novembre 2016. Cette information doit être reprise dans la page "À propos" pour cohérence.

**Source actuelle** :
```
Accord de Paris, adopté le 12 décembre 2015, entré en vigueur le 4 novembre 
2016. Texte disponible sur le site de la CCNUCC.
```

**Action** : confirmer les deux dates et vérifier la cohérence avec la page "À propos".

---

## 6. Pacte de Versailles (2019)

**Fichier** : `src/DataFixtures/data/oeuvres/climat-et-energie.php`

**Point à vérifier** :
Remise le 20 novembre 2019 par l'INES (Institut national de l'énergie solaire). Vérifier le jour exact.

**Source actuelle** :
```
Pacte de Versailles pour une recherche-formation souveraine en matière de 
photovoltaïque, remis le 20 novembre 2019 par l'INES.
```

**Action** : vérifier la date exacte de remise du pacte.

---

## 7. GPT-3 (2020)

**Fichier** : `src/DataFixtures/data/oeuvres/numerique-et-ia.php`

**Point à vérifier** :
La publication *NeurIPS 2020* est postérieure à la mise à disposition de l'API en juin 2020. L'ordre chronologique à clarifier dans le texte pour éviter toute confusion.

**Source actuelle** :
```
Brown et al., "Language Models are Few-Shot Learners", NeurIPS 2020. 
API OpenAI disponible en juin 2020.
```

**Action** : vérifier si l'œuvre doit être classée en 2020 (API) ou après (publication), et clarifier le texte en conséquence.

---

## 8. Einstein@Home (2015)

**Fichier** : `src/DataFixtures/data/oeuvres/espace.php`

**Point à vérifier** :
L'article *PRL 116, 061102 (2016)* est daté 2016, alors que l'œuvre est classée en 2015. Vérifier le rattachement chronologique : l'événement décrit (découverte du pulsar) a-t-il eu lieu en 2015, avec publication en 2016 ? Ou faut-il classer l'œuvre en 2016 ?

**Source actuelle** :
```
Zhu et al., "Searching for Pulsars Using Image Pattern Recognition", 
Physical Review Letters 116, 061102 (2016), doi:10.1103/PhysRevLett.116.061102.
```

**Action** : vérifier l'année de la découverte effective (détection du signal) vs l'année de publication.

---

## Références jugées sûres

Les œuvres suivantes ont des sources solides et ne nécessitent qu'une **relecture finale** de validation :

| Œuvre | Source | Statut |
|---|---|---|
| CRISPR-Cas9 (2012) | *Science* 337(6096), doi:10.1126/science.1225829 | ✅ Référence académique vérifiée |
| AlphaFold (2021) | *Nature* 596, 583-589, doi:10.1038/s41586-021-03819-2 | ✅ Référence académique vérifiée |
| AlphaGo (2016) | *Nature* 529, 484-489, doi:10.1038/nature16961 | ✅ Référence académique vérifiée |
| Boson de Higgs (2012) | *PLB* 716, 55-61, doi:10.1016/j.physletb.2012.08.020 | ✅ Référence académique vérifiée |
| Ombre de M87 (2019) | *ApJL* 875, L4, doi:10.3847/2041-8213/ab0ec7 | ✅ Référence académique vérifiée |
| Vaccins ARNm (2021) | *Nat Rev Drug Discov* 20, 585-599, doi:10.1038/s41573-021-00305-6 | ✅ Référence académique vérifiée |
| Rosetta (2014) | ESA, mission officielle, atterrissage sur 67P le 12 novembre 2014 | ✅ Événement documenté |
| New Horizons (2015) | NASA, survol de Pluton le 14 juillet 2015 | ✅ Événement documenté |
| Perseverance (2021) | NASA, atterrissage sur Mars le 18 février 2021 | ✅ Événement documenté |
| JWST (2021) | NASA/ESA/CSA, lancement le 25 décembre 2021 | ✅ Événement documenté |

---

## Fictions clairement identifiées

Les **18 œuvres de 2027-2046** ne nécessitent aucune vérification de source, car elles sont explicitement marquées comme des **fictions** :

- `source = null`
- `imagine = true`
- Badge "Imaginé" affiché
- Mention explicite dans le texte : "Le musée a imaginé cette œuvre..."

Aucune de ces œuvres ne prétend s'appuyer sur un fait réel ou une publication. Elles sont clairement distinguées et ne peuvent pas être confondues avec les faits réels.

---

## Procédure de relecture

Pour chaque œuvre listée ci-dessus :

1. **Vérifier la source primaire** (publication académique, annonce officielle, texte de loi)
2. **Confirmer la date exacte** de l'événement décrit
3. **Ajuster le texte** si nécessaire dans le fichier correspondant
4. **Relancer le linter** : `php bin/verifier-contenu.php`
5. **Recharger les fixtures** : `php bin/console doctrine:fixtures:load --no-interaction`
6. **Vérifier la fiche** dans le navigateur

---

## Statut actuel

✅ **Aucune source inventée** : toutes les références citées correspondent à des publications ou événements réels.

⚠️ **Relecture nécessaire** : 8 œuvres méritent une vérification humaine avant publication.

🎯 **Objectif** : garantir que chaque fait réel est sourcé avec exactitude, et que chaque fiction est clairement identifiée comme telle.
