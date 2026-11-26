// Menu burger (mobile)
const burger = document.getElementById('burger');
const menu = document.getElementById('menu-principal');

function fermerMenu() {
    menu.classList.remove('ouvert');
    burger.setAttribute('aria-expanded', 'false');
}

if (burger && menu) {
    burger.addEventListener('click', function () {
        const ouvert = menu.classList.toggle('ouvert');
        burger.setAttribute('aria-expanded', ouvert);
    });

    // un clic sur un lien referme le menu, Contact compris
    menu.addEventListener('click', function (e) {
        if (e.target.closest('a')) {
            fermerMenu();
        }
    });
}


// Modale de contact
const modale = document.getElementById('modale-contact');
const boutonFermer = document.getElementById('fermer-modale');

// l'element qui a ouvert la modale : on lui rend le focus a la fermeture
let ouvreurModale = null;

function ouvrirModale(lien) {
    ouvreurModale = lien;
    modale.classList.add('ouverte');
    document.body.classList.add('sans-defilement');
    boutonFermer.focus();

    // depuis une page photo, on preremplit le champ Ref. photo de Contact Form 7
    const champRef = document.getElementById('cf7-ref');
    if (lien.dataset.ref && champRef) {
        champRef.value = lien.dataset.ref;
    }
}

function fermerModale() {
    modale.classList.remove('ouverte');
    document.body.classList.remove('sans-defilement');

    if (ouvreurModale) {
        // en mobile le lien est cache dans le menu : le focus revient alors au burger
        const cible = ouvreurModale.offsetParent ? ouvreurModale : burger;
        cible.focus();
    }
}

if (modale) {

    // tous les liens qui pointent vers #contact ouvrent la modale
    document.querySelectorAll('a[href*="#contact"]').forEach(function (lien) {
        lien.addEventListener('click', function (e) {
            e.preventDefault();
            ouvrirModale(lien);
        });
    });

    boutonFermer.addEventListener('click', fermerModale);

    // clic sur le fond noir = fermeture
    modale.addEventListener('click', function (e) {
        if (e.target === modale) {
            fermerModale();
        }
    });
}

// Echap ferme la modale, ou le menu mobile
document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') {
        return;
    }
    if (modale && modale.classList.contains('ouverte')) {
        fermerModale();
    } else if (menu && menu.classList.contains('ouvert')) {
        fermerMenu();
        burger.focus();
    }
});


// Lightbox
const lightbox = document.getElementById('lightbox');
const lightboxImage = document.getElementById('lightbox-image');

// la liste des photos de la lightbox, relue a chaque ouverture
let photosLightbox = [];
let indexLightbox = 0;
let ouvreurLightbox = null;

function afficherDansLightbox(index) {

    // on boucle : apres la derniere on revient a la premiere
    if (index < 0) {
        index = photosLightbox.length - 1;
    }
    if (index >= photosLightbox.length) {
        index = 0;
    }
    indexLightbox = index;

    const bouton = photosLightbox[index];
    lightboxImage.src = bouton.dataset.image;
    lightboxImage.alt = bouton.dataset.titre;
    document.getElementById('lightbox-reference').textContent = bouton.dataset.reference;
    document.getElementById('lightbox-categorie').textContent = bouton.dataset.categorie;
}

function fermerLightbox() {
    lightbox.classList.remove('ouverte');
    document.body.classList.remove('sans-defilement');
    // on vide la source pour ne pas garder l'image en memoire
    lightboxImage.src = '';

    if (ouvreurLightbox) {
        ouvreurLightbox.focus();
    }
}

if (lightbox) {

    // delegation sur le document : les vignettes chargees en Ajax n'existent
    // pas encore au moment ou ce script s'execute
    document.addEventListener('click', function (e) {

        const bouton = e.target.closest('.carte-photo__plein-ecran');
        if (!bouton) {
            return;
        }

        photosLightbox = Array.from(document.querySelectorAll('.carte-photo__plein-ecran'));
        afficherDansLightbox(photosLightbox.indexOf(bouton));
        lightbox.classList.add('ouverte');
        document.body.classList.add('sans-defilement');

        ouvreurLightbox = bouton;
        document.getElementById('lightbox-fermer').focus();
    });

    document.getElementById('lightbox-precedente').addEventListener('click', function () {
        afficherDansLightbox(indexLightbox - 1);
    });

    document.getElementById('lightbox-suivante').addEventListener('click', function () {
        afficherDansLightbox(indexLightbox + 1);
    });

    document.getElementById('lightbox-fermer').addEventListener('click', fermerLightbox);

    // clic sur le fond noir
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            fermerLightbox();
        }
    });

    // navigation au clavier quand la lightbox est ouverte
    document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('ouverte')) {
            return;
        }
        if (e.key === 'Escape') {
            fermerLightbox();
        }
        if (e.key === 'ArrowLeft') {
            afficherDansLightbox(indexLightbox - 1);
        }
        if (e.key === 'ArrowRight') {
            afficherDansLightbox(indexLightbox + 1);
        }
    });
}


// Catalogue de la page d'accueil : filtres, tri et "Charger plus"
const grille = document.getElementById('grille-photos');

if (grille) {

    const filtreCategorie = document.getElementById('filtre-categorie');
    const filtreFormat = document.getElementById('filtre-format');
    const filtreTri = document.getElementById('filtre-tri');
    const message = document.getElementById('catalogue-message');
    // absent quand il y a 8 photos ou moins
    const boutonPlus = document.getElementById('charger-plus');

    let page = 1;

    // chaque requete a un numero : seule la reponse de la derniere est affichee
    let numeroRequete = 0;

    function montrerBouton(visible) {
        if (boutonPlus) {
            boutonPlus.style.display = visible ? 'inline-flex' : 'none';
            boutonPlus.disabled = false;
        }
    }

    // remplace = true quand on change un filtre (on repart de zero),
    // false quand on clique sur "Charger plus" (on ajoute a la suite)
    function chargerPhotos(remplace) {

        numeroRequete = numeroRequete + 1;
        const numero = numeroRequete;

        message.textContent = '';
        if (boutonPlus) {
            boutonPlus.disabled = true;
        }

        const donnees = new FormData();
        donnees.append('action', 'photos_catalogue');
        donnees.append('nonce', motaphotoAjax.nonce);
        donnees.append('page', page);
        donnees.append('categorie', filtreCategorie.value);
        donnees.append('format', filtreFormat.value);
        donnees.append('tri', filtreTri.value || 'DESC');

        fetch(motaphotoAjax.url, { method: 'POST', body: donnees })
            .then(function (reponse) {
                // fetch ne signale pas tout seul un 403 (nonce perime) ou un 500
                if (!reponse.ok) {
                    throw new Error('Erreur ' + reponse.status);
                }
                return reponse.json();
            })
            .then(function (data) {

                // un filtre plus recent a ete choisi entre-temps
                if (numero !== numeroRequete) {
                    return;
                }

                if (remplace) {
                    grille.innerHTML = data.html;
                } else {
                    grille.insertAdjacentHTML('beforeend', data.html);
                }

                if (!grille.querySelector('.carte-photo')) {
                    message.textContent = 'Aucune photo ne correspond à ces filtres.';
                }

                // le bouton disparait quand il n'y a plus rien a charger
                montrerBouton(data.reste);
            })
            .catch(function () {
                if (numero !== numeroRequete) {
                    return;
                }
                message.textContent = 'Les photos n\'ont pas pu être chargées. Rechargez la page puis réessayez.';
                montrerBouton(false);
            });
    }

    [filtreCategorie, filtreFormat, filtreTri].forEach(function (champ) {
        champ.addEventListener('change', function () {
            page = 1;
            chargerPhotos(true);
        });
    });

    if (boutonPlus) {
        boutonPlus.addEventListener('click', function () {
            page = page + 1;
            chargerPhotos(false);
        });
    }
}
