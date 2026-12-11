# Charte graphique & Design System - EventManager

> Document généré pour le niveau 2 - Étape 9 : Design finalisé
> Basé sur les décisions du 07/12/2026 (inspiration billetclic.com)

---

## 1. Identité visuelle

| Élément | Valeur |
|---------|--------|
| **Nom** | EventManager |
| **Logo** | Texte "EventManager" en `--rose` (#C2185B), poids 800, -0.5px letter-spacing |
| **Couleur principale** | `--rose` = `#C2185B` (Magenta vif) — Titres, prix, boutons action primaire |
| **Couleur d'accent** | `--bleu` = `#1D5FD1` — Bouton connexion, focus, états actifs |
| **Couleur secondaire** | `--sombre` = `#1E1B2E` — Header, titres cartes, boutons secondary |
| **Fond page** | `--fond` = `#F8F9FA` (Gris très clair) |
| **Blanc** | `--blanc` = `#FFFFFF` — Cartes, modales, inputs |
| **Texte principal** | `--texte` = `#1A1A2E` (Presque noir) |
| **Texte doux** | `--texte-doux` = `#6B7280` (Gris moyen) — Secondaire, placeholders |

---

## 2. Typographie

```css
font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
```

| Usage | Taille | Poids | Couleur | Exemple |
|-------|--------|-------|---------|---------|
| Logo / H1 principal | 1.5–1.75rem | 800 | `--rose` | "EventManager", titres de page |
| H2 / Titres sections | 1.25rem | 700 | `--sombre` / `--rose` | "Mes inscriptions", "Tableau de bord" |
| H3 / Titres cartes | 1.25rem | 700 | `--rose` | Titre événement dans carte |
| Texte normal | 1rem (16px) | 400 | `--texte` | Paragraphes, infos |
| Texte secondaire | 0.95rem | 400 | `--texte-doux` | Lieu, catégorie, dates |
| Prix | 1.5rem | 800 | `--rose` | "20 000 Ar" |
| Badges / Labels | 0.85rem | 600 | Selon variante | "Confirmée", "En attente" |
| Boutons | 0.95rem | 600 | `--texte-clair` | "Réserver", "Se connecter" |
| Petits textes / Mentions | 0.875rem | 400 | `--texte-doux` | Copyright, pagination |

**Hiérarchie claire** : Titre (rose, gros, gras) > Sous-titre (sombre, moyen) > Corps (noir, normal) > Secondaire (gris, petit)

---

## 3. Composants (3 niveaux max)

### Boutons

| Niveau | Classe | Usage | Visuel |
|--------|--------|-------|--------|
| **Primaire** | `.btn-primary` | Action principale (Réserver, S'inscrire, Payer, Filtrer) | Gradient rose, blanc, shadow rose |
| **Secondaire** | `.btn-secondary` | Action secondaire (Modifier, Voir détails, Annuler) | Gradient sombre, blanc, shadow sombre |
| **Connexion** | `.btn-connexion` | Authentification seule (Se connecter) | Gradient bleu, blanc, shadow bleu |
| **Outline** | `.btn-outline` | Action tertiaire / annulation (Réinitialiser, Retour) | Transparent, bordure grise, texte sombre |
| **Danger** | `.btn-danger` | Destructif (Supprimer, Annuler inscription, Désactiver) | Gradient rouge, blanc, shadow rouge |

**États** : Hover = `translateY(-2px)` + shadow accentuée | Active = `translateY(0)` | Focus = outline bleu 3px

**Tailles** : Par défaut `padding: 8px 24px`, `min-height: 44px` | `.btn-full` = `width: 100%` | Mobile = tous `.btn-full`

### Cartes

| Type | Classe | Usage |
|------|--------|-------|
| **Standard** | `.card` | Conteneur principal (listes, formulaires, dashboard) |
| **Événement** | `.event-card` | Carte événement (image haut, contenu bas, actions sticky) |
| **Statistique** | `.stat-card` | KPI dashboard (valeur grande + label) |
| **Sidebar** | `.sidebar` | Panneau latéral (catégories, filtres) |

**Style commun** : Glassmorphism
```css
background: rgba(255,255,255,0.85);
backdrop-filter: blur(10px);
border: 1px solid rgba(255,255,255,0.3);
box-shadow: 0 8px 32px rgba(0,0,0,0.1);
border-radius: 16px;
```

### Badges (statuts)

| Statut | Classe | Couleur texte | Couleur fond |
|--------|--------|---------------|--------------|
| Succès / Confirmé | `.badge-success` | `#065F46` | `#D1FAE5` |
| Attente / Warning | `.badge-warning` | `#92400E` | `#FEF3C7` |
| Danger / Annulé | `.badge-danger` | `#991B1B` | `#FEE2E2` |
| Info / En attente | `.badge-info` | `#1E40AF` | `#DBEAFE` |

### Formulaires

- **Label** : `--texte`, 600, mb-8px
- **Input/Select** : Blanc, bordure `--bordure`, radius 12px, 48px min-height
- **Focus** : Bordure `--bleu` + `box-shadow: 0 0 0 3px rgba(29,95,209,0.1)`
- **Erreur** : Texte `--erreur-texte` (`#991B1B`), petit, près du champ, `role="alert"`
- **Saisie conservée** : `value="<?= e($data['champ'] ?? '') ?>"`

### Tableaux

- **Header** : Gradient sombre, texte blanc, 600
- **Lignes** : Glassmorphism, hover `rgba(194,24,91,0.05)`
- **Responsive** : `.table-responsive` + `overflow-x: auto` sur mobile

---

## 4. Layout & Grille

### Container
```css
.container { max-width: 1200px; margin: 0 auto; padding: 0 16px; }
```

### Grille événements (responsive)
```css
.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 32px;
}
/* Mobile ≤ 768px */
@media (max-width: 768px) {
    .events-grid { grid-template-columns: 1fr; gap: 24px; }
}
```
→ **Desktop** : 3-4 colonnes selon largeur | **Mobile** : 1 colonne

### Grille dashboard
```css
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 32px;
}
```

### Layout principal (desktop ≥ 769px)
```css
.main-layout {
    display: grid;
    grid-template-columns: 1fr 300px;  /* Contenu + Sidebar */
    gap: 32px;
}
```

---

## 5. États d'écran

| État | Classe | Visuel |
|------|--------|--------|
| **Vide** | `.empty-state` | Icône 3rem, texte centré, bouton action |
| **Chargement** | `.loading-state` | Spinner CSS (40px, border-top rose, spin 1s) |
| **Erreur** | `.error-state` | Icône, texte erreur, bouton réessayer |
| **Confirmation** | `.confirm-dialog` | Glassmorphism, max-width 500px, rouge titre |

---

## 6. Navigation

### Header (sticky)
- Logo gauche | Hamburger mobile (3 barres) | Nav droite (liens + boutons auth)
- **Mobile** : Nav en drawer latéral droit (80%, max 300px), overlay sombre
- **Breadcrumb** : Sous header, liens grisés, aktuel non-cliquable

### Menu selon rôle

| Rôle | Menu affiché |
|------|--------------|
| Visiteur | Accueil, Événements, Connexion, Inscription |
| Participant | + Mes inscriptions, Profil, Déconnexion |
| Organisateur | + Créer événement, Mes événements, Inscriptions, Tableau de bord |
| Responsable | + Tous événements, Tous inscriptions, Tableau de bord global, Admin catégories |
| Administrateur | + Gestion comptes, Gestion catégories, Corbeille |

---

## 7. Messages Flash (retours utilisateur)

| Type | Classe | Icône | Couleur | Usage |
|------|--------|-------|---------|-------|
| Succès | `.flash-success` | ✅ | Vert (`#065F46`/`#D1FAE5`) | Action réussie |
| Erreur | `.flash-error` | ❌ | Rouge (`#991B1B`/`#FEE2E2`) | Échec, validation |
| Info | `.flash-info` | ℹ️ | Bleu (`#1E40AF`/`#DBEAFE`) | Info neutre |

**Position** : Sous breadcrumb, au-dessus du main  
**Animation** : Aucune (accessibilité `prefers-reduced-motion`)

---

## 8. Accessibilité (WCAG 2.1 AA)

- **Focus visible** : Outline bleu 3px + offset 2px sur tous éléments interactifs
- **Skip link** : "Aller au contenu principal" (premier élément tabulable)
- **ARIA** : `role="alert"` sur erreurs, `aria-describedby`/`aria-invalid` sur champs invalides, `aria-label` sur selects sans label visible
- **Contraste** : Vérifié (voir `docs/CONTRAST_CHECK.md`) — Minimum 4.1:1 (texte secondaire sur glass), 4.5:1+ partout ailleurs
- **Taille zones cliquables** : Min 44×44px (boutons, liens, inputs)
- **Réduit mouvement** : `@media (prefers-reduced-motion: reduce)` désactive transitions/animations
- **Texte + icône** : Messages jamais couleur seule (icône + texte)

---

## 9. Responsive Breakpoints

| Breakpoint | Largeur | Changements |
|------------|---------|-------------|
| **Mobile** | ≤ 768px | HTML 14px, container padding 8px, hamburger visible, nav drawer, grille 1 col, boutons full-width, formulaires empilés |
| **Tablet/Desktop** | ≥ 769px | HTML 16px, container padding 16px, hamburger caché, nav inline, grille multi-col, sidebar 300px fixe |

---

## 10. Fichiers sources

| Fichier | Description |
|---------|-------------|
| `public/css/style.css` | **Design system complet** (variables, composants, responsive, 1050 lignes) |
| `app/views/layout.php` | Layout principal (header, nav, breadcrumb, flash, footer, skip link) |
| `app/views/components/states.php` | Composants états (empty, loading, error, confirm) |
| `app/views/components/confirm.php` | Dialogue confirmation suppression |

---

## 11. Captures d'écran (à ajouter dans le dépôt)

```
docs/screenshots/
├── home-desktop.png
├── home-mobile.png
├── events-list.png
├── event-detail.png
├── registration-form.png
├── my-registrations.png
├── dashboard.png
├── profile.png
├── admin-users.png
└── trash.png
```

> **Note** : Les maquettes initiales (crayon/papier + inspiration billetclic.com) ne sont pas versionnées. Ce document sert de référence unique.

---

## 12. Historique des décisions

| Date | Décision | Auteur |
|------|----------|--------|
| 07/12/2026 | Choix palette rose/bleu/sombre, inspiration billetclic.com | Binôme |
| 07/12/20226 | Glassmorphism comme style principal cartes | Binôme |
| 08/12/2026 | Breakpoint mobile 768px, grille minmax(280px, 1fr) | ETU 2 |
| 08/12/2026 | 3 niveaux boutons max (primary/secondary/outline + danger) | ETU 1 |
| 08/12/2026 | Focus visible bleu 3px, skip link, ARIA complet | ETU 1 |