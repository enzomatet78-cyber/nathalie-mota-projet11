# Thème « motaphoto » — site de Nathalie Mota

Thème WordPress développé de zéro pour le site de Nathalie Mota, photographe événementiel
(projet 11 du parcours Développeur WordPress d'OpenClassrooms).

## Ce que fait le thème

- **Type de contenu `photo`** et taxonomies `categorie-photo` et `format-photo` (`inc/cpt-photo.php`).
- **Champs SCF** : référence, type (argentique ou numérique) et « photo de l'accueil ».
- **Page d'accueil** (`front-page.php`) : grande photo, filtres catégorie et format, tri par date
  et bouton « Charger plus ». Les 8 premières photos sont affichées en PHP ; la suite arrive en Ajax
  (`inc/ajax-photos.php`, action `photos_catalogue`, protégée par un nonce).
- **Page d'une photo** (`single-photo.php`) : informations, photo précédente et suivante, et deux
  photos de la même catégorie.
- **Modale de contact** (Contact Form 7), avec la référence de la photo déjà remplie.
- **Lightbox** : plein écran, photo précédente et suivante, clavier (flèches et Échap).
- **Menu mobile** (burger) et mise en page adaptée du téléphone au grand écran.

## Extensions nécessaires

- Secure Custom Fields
- Contact Form 7

## Installation

1. Copier le dossier du thème dans `wp-content/themes/motaphoto/`.
2. Activer le thème dans Apparence > Thèmes.
3. Le groupe de champs SCF et le formulaire de contact sont dans la base de données du site
   (archive fournie à la cliente).

## Fichiers

| Fichier | Rôle |
|---|---|
| `functions.php` | chargement des styles, du script et des polices, menus, tailles d'images |
| `inc/cpt-photo.php` | type de contenu `photo` et taxonomies |
| `inc/ajax-photos.php` | réponse Ajax du catalogue (filtres, tri, pagination) |
| `header.php`, `footer.php` | en-tête, menu, pied de page, modale et lightbox |
| `front-page.php` | page d'accueil |
| `single-photo.php` | page d'une photo |
| `template-parts/carte-photo.php` | une vignette du catalogue |
| `index.php`, `page.php`, `404.php` | archives, pages simples et page d'erreur |
| `assets/js/script.js` | menu, modale, lightbox et catalogue Ajax |
| `style.css` | toute la mise en forme |
