# Test utilisateur externe - Parcours complet

> Document généré pour le niveau 2 - Étape 9 : Design finalisé
> Critère : "Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme"

---

## Protocole de test

**Date** : ___________  
**Testeur** : ___________ (nom, pas membre du binôme)  
**Profil** : □ Étudiant □ Professionnel □ Autre : ___________  
**Appareil** : □ Desktop □ Laptop □ Tablette □ Mobile  
**Navigateur** : □ Chrome □ Firefox □ Safari □ Edge  

**Instructions données au testeur** :
> "Tu es un participant qui veut s'inscrire à une formation. Voici tes identifiants : nyavosedraniaina@gmail.com / Demo1234!. Essaie de faire une inscription complète jusqu'au paiement. Dis-moi tout ce qui te semble confus, manquant ou cassé."

---

## Scénario de test

| Étape | Action attendue | Résultat | Commentaires testeur |
|-------|----------------|----------|---------------------|
| 1 | Arriver sur `/` (accueil) | ☐ OK / ☐ KO | |
| 2 | Cliquer "Se connecter" → `/login` | ☐ OK / ☐ KO | |
| 3 | Saisir identifiants participant + valider | ☐ OK / ☐ KO | |
| 4 | Redirection vers `/events` (ou page intention) | ☐ OK / ☐ KO | |
| 5 | Voir liste événements, filtrer "Formation" | ☐ OK / ☐ KO | |
| 6 | Cliquer "Formation Flight PHP" → détail | ☐ OK / ☐ KO | |
| 7 | Cliquer "Réserver" → choix billet/quantité | ☐ OK / ☐ KO | |
| 8 | Valider inscription → message succès | ☐ OK / ☐ KO | |
| 9 | Redirection `/my-registrations` | ☐ OK / ☐ KO | |
| 10 | Voir inscription "En attente", cliquer "Payer" | ☐ OK / ☐ KO | |
| 11 | Saisir montant, choisir mode, valider | ☐ OK / ☐ KO | |
| 12 | Voir solde = 0, statut "Confirmée" | ☐ OK / ☐ KO | |
| 13 | Rafraîchir page (F5) → contexte conservé | ☐ OK / ☐ KO | |
| 14 | Bouton "Retour" navigateur → pas de perte | ☐ OK / ☐ KO | |

---

## Critères d'ergonomie (noter 1-5)

| Critère | Note | Commentaire |
|---------|------|-------------|
| **Clarté** : Les libellés, messages sont compréhensibles | /5 | |
| **Feedback** : Après chaque action, on sait si ça a marché | /5 | |
| **Navigation** : Fil d'Ariane, retour, menu faciles | /5 | |
| **Erreurs** : Messages d'erreur clairs, près du champ | /5 | |
| **Mobile** : Utilisable sur téléphone (si testé) | /5 | |
| **Vitesse** : Pages chargent vite, pas d'attente confuse | /5 | |
| **Confiance** : On se sent en sécurité (pas d'erreur technique visible) | /5 | |

---

## Problèmes remontés

| # | Description | Gravité (Bloquant/Majeur/Mineur/Cosmétique) | Correction apportée |
|---|-------------|---------------------------------------------|---------------------|
| 1 | | | |
| 2 | | | |
| 3 | | | |
| 4 | | | |
| 5 | | | |

---

## Corrections apportées suite au test

| Problème | Correction | Fichier(s) modifié(s) | Validé |
|----------|------------|----------------------|--------|
| | | | ☐ |
| | | | ☐ |
| | | | ☐ |

---

## Signature

**Testeur** : _________________________   **Date** : ___________  
**Membre binôme (observateur)** : _________________________   **Date** : ___________

---

## Note pour la fiche d'avancement

> **Remarques de la personne qui a testé et corrections apportées :**
> 
> [Copier ici les commentaires principaux et corrections]