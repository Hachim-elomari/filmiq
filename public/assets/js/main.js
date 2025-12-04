//JS pour index.html (navigation, clics, etc.)


/* ================================= */
/* REDIRECTION VERS LA FICHE FILM    */
/* ================================= */

/*
  Ce script gère les clics sur les cartes de films dans index.html.
  Lorsqu'un utilisateur clique sur un film, il est redirigé vers movie.html
  avec l'ID du film passé dans l'URL (?id=XXX).
*/

/* Sélection de toutes les cartes de film */
const movieCards = document.querySelectorAll(".movie-card");

/* Parcours de chaque carte */
movieCards.forEach(card => {

  /* Écoute l’événement click sur la carte */
  card.addEventListener("click", () => {

    /* Récupération de l’ID du film depuis l’attribut data-id */
    const movieId = card.getAttribute("data-id");

    /* Vérification que l’ID existe */
    if (movieId) {

      /* Redirection vers la page fiche film avec l’ID dans l’URL */
      window.location.href = `movie.html?id=${movieId}`;

    } else {

      /* Log utile pour les développeurs si un ID n’est pas défini */
      console.warn("Aucun data-id trouvé pour cette carte film.");
    }

  });

});
