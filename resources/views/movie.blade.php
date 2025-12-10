<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FilmIQ - Fiche film</title>

  <!-- Même feuille de style et même police que les autres pages -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
  <div class="container">

    <!-- Barre latérale -->
    <aside class="sidebar">
      <h2>🎬 Genres</h2>
      <ul>
        <li>
          <a href="{{ route('home') }}" style="color:#ffca2c; text-decoration:none;">
            Tous
          </a>
        </li>

        @foreach($genresSidebar as $genre)
          <li>
            <a href="{{ route('home', ['genre' => $genre->genre_id]) }}" style="color:#ffffff; text-decoration:none;">
              {{ $genre->genre_nom }}
            </a>
          </li>
        @endforeach
      </ul>
    </aside>



    <!-- Contenu principal -->
    <main class="main-content">

      <div class="movie-detail-page">

        <!-- En-tête fiche film : lien de retour -->
        <div class="movie-detail-header">
          <a href="{{ route('home') }}" class="back-link">← Retour à la liste des films</a>
        </div>

        <!-- Bloc "hero" avec affiche + infos principales + note -->
        <section class="movie-hero">

          <!-- Affiche du film -->
          <div class="movie-poster-wrapper">
            <img src="{{ asset($film->film_affiche_url) }}" alt="Affiche de {{ $film->film_titre }}"
              class="movie-poster-large" id="movie-poster">
          </div>

          <!-- Infos texte + note -->
          <div class="movie-info">
            <h1 class="movie-title" id="movie-title">
              {{ $film->film_titre }}
              @if($film->film_type === 'SERIE')
                <span style="font-size:0.6em; font-weight:400;">(Série)</span>
              @endif
            </h1>

            <!-- Meta de base : année, durée, genres -->
            <div class="movie-meta">
              <span class="movie-year" id="movie-year">
                @if($film->film_date_sortie)
                  {{ \Illuminate\Support\Str::of($film->film_date_sortie)->substr(0, 4) }}
                @endif
              </span>

              <span class="movie-duration" id="movie-duration">
                @if($film->film_duree_minutes)
                  {{ intdiv($film->film_duree_minutes, 60) }}h {{ $film->film_duree_minutes % 60 }}min
                @endif
              </span>

              <span class="movie-genre" id="movie-genres">
                @if(!empty($filmGenres))
                  {{ implode(' • ', $filmGenres) }}
                @else
                  Genre inconnu
                @endif
              </span>

            </div>

            <!-- Infos complémentaires -->
            <div class="movie-extra">
              <p class="movie-release-date">
                <strong>Date de sortie :</strong>
                <span id="movie-release-date">
                  {{ $film->film_date_sortie ?? 'Non renseignée' }}
                </span>
              </p>
              <p class="movie-original-title">
                <strong>Titre original :</strong>
                <span id="movie-original-title">
                  {{ $film->film_titre }}
                </span>
              </p>
            </div>

            <!-- Résumé des notes -- Afficher la note moyenne & nombre d’avis -->
            <div class="rating-summary">
              <div class="rating-score">
                <span class="rating-value" id="movie-rating-value">
                  {{ $avgNote ? number_format($avgNote, 1, ',', ' ') : 'N/A' }}
                </span>
                <span class="rating-scale">/ 5</span>
              </div>
              <div class="rating-details">
                <div class="rating-stars" id="movie-rating-stars">
                  ★ ★ ★ ★ ☆ {{-- plus tard : calculer les étoiles dynamiquement --}}
                </div>
                <div class="rating-count">
                  Basé sur <span id="movie-rating-count">{{ $countAvis }}</span> avis
                </div>
              </div>
            </div>

            <!-- Actions principales : 
                 - "Noter ce film" fait défiler vers le formulaire "Laisser un avis" -->
            <div class="movie-actions">
              @auth
                <button class="btn-primary" type="button"
                  onclick="document.getElementById('review-form').scrollIntoView({behavior:'smooth'});">
                  Noter ce film
                </button>
              @else
                <button class="btn-primary" type="button" onclick="window.location='{{ route('login') }}'">
                  Se connecter pour noter
                </button>
              @endauth
            </div>

            
          </div>
        </section>

        <!-- Layout principal : colonne gauche (synopsis + avis) / colonne droite (bande-annonce + infos) -->
        <section class="movie-layout">

          <!-- Colonne principale -->
          <div class="movie-main-column">

            <!-- Synopsis : maintenant dynamique depuis la BDD -->
            <section class="movie-section">
              <h2>Synopsis</h2>
              <p class="movie-synopsis" id="movie-synopsis">
                {{ $film->film_synopsis ?? 'Synopsis non disponible pour le moment.' }}
              </p>
            </section>

            <!-- Avis des utilisateurs -->
            <section class="movie-section reviews-section">
              <div class="section-header">
                <h2>Avis des utilisateurs</h2>
                <span class="review-count" id="review-count-label">
                  ({{ $countAvis }} avis)
                </span>
              </div>

              @forelse($avis as $item)
                <article class="review-card">
                  <header class="review-header">
                    <span class="review-author">{{ $item->user_pseudo }}</span>
                    <span class="review-date">
                      {{ \Carbon\Carbon::parse($item->avis_date_creation)->format('d/m/Y') }}
                    </span>
                  </header>

                  <div class="review-rating">
                    {{-- affichage simple en étoiles : note sur 5 --}}
                    @for($i = 1; $i <= 5; $i++)
                      @if($i <= $item->avis_note)
                        ★
                      @else
                        ☆
                      @endif
                    @endfor
                  </div>

                  <p class="review-text">
                    {{ $item->avis_commentaire ?? 'Pas de commentaire.' }}
                  </p>

                  {{-- Actions pour l’auteur de l’avis uniquement --}}
                  @auth
                    @if($item->user_id == auth()->id())
                      <div style="margin-top:8px; display:flex; gap:8px; flex-wrap:wrap;">
                        {{-- Bouton supprimer --}}
                        <form action="{{ route('films.avis.delete', $item->avis_id) }}" method="POST"
                          onsubmit="return confirm('Supprimer cet avis ?');">
                          @csrf
                          <button type="submit" class="btn-secondary" style="background:#8b1f1f;">
                            🗑 Supprimer
                          </button>
                        </form>

                        {{-- Mini-formulaire de modification inline --}}
                        <details style="margin-top:4px;">
                          <summary style="cursor:pointer; color:#ffca2c;">✏ Modifier cet avis</summary>
                          <form action="{{ route('films.avis.update', $item->avis_id) }}" method="POST" class="auth-form"
                            style="margin-top:8px;">
                            @csrf
                            <div class="input-box">
                              <label>Note (1 à 5)</label>
                              <select name="note" required>
                                @for($i = 1; $i <= 5; $i++)
                                  <option value="{{ $i }}" {{ $i == $item->avis_note ? 'selected' : '' }}>
                                    {{ $i }}
                                  </option>
                                @endfor
                              </select>
                            </div>

                            <div class="input-box">
                              <label>Commentaire</label>
                              <textarea name="commentaire" rows="2">{{ $item->avis_commentaire }}</textarea>
                            </div>

                            <button type="submit" class="btn-primary">
                              Enregistrer les modifications
                            </button>
                          </form>
                        </details>
                      </div>
                    @endif
                  @endauth

                </article>
              @empty
                <p>Aucun avis pour le moment. Soyez le premier à commenter !</p>
              @endforelse


              {{-- Formulaire d’ajout d’avis (pour utilisateurs connectés) --}}
              @auth
                <section class="movie-section">
                  <h3>Laisser un avis</h3>

                  @if(session('success'))
                    <p style="color: green; margin-bottom:10px;">
                      {{ session('success') }}
                    </p>
                  @endif

                  @if($errors->any())
                    <p style="color: red; margin-bottom:10px;">
                      {{ $errors->first() }}
                    </p>
                  @endif

                  {{-- id="review-form" sert d’ancre pour le bouton "Noter ce film" plus haut --}}
                  <form id="review-form" action="{{ route('films.avis.store', $film->film_id) }}" method="POST"
                    class="auth-form">
                    @csrf

                    <div class="input-box">
                      <label>Note (1 à 5)</label>
                      <select name="note" required>
                        <option value="">Choisir…</option>
                        @for($i = 1; $i <= 5; $i++)
                          <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                      </select>
                    </div>

                    <div class="input-box">
                      <label>Commentaire (optionnel)</label>
                      <textarea name="commentaire" rows="3" placeholder="Votre avis..."></textarea>
                    </div>

                    <button type="submit" class="btn-primary">
                      Publier mon avis
                    </button>
                  </form>
                </section>
              @else
                <div class="add-review-placeholder">
                  <p>
                    <a href="{{ route('login') }}">Connectez-vous</a> pour ajouter un avis.
                  </p>
                </div>
              @endauth
            </section>

            <!-- Ancienne zone placeholder : conservée pour référence, mais plus utile
                 car le vrai formulaire est maintenant affiché juste au-dessus -->
            {{--
            <div class="add-review-placeholder">
              <p>
                Le formulaire pour ajouter un avis apparaîtra ici pour les utilisateurs connectés.
              </p>
            </div>
            --}}

          </div> <!-- fin .movie-main-column -->

          <!-- Colonne latérale (droite) -->
          <aside class="movie-side-column">

            <!-- Bande-annonce -->
            <section class="movie-section trailer-section">
              <h2>Bande-annonce</h2>
              <div class="trailer-wrapper">
                <!-- URL de la vidéo YouTube prise depuis la BDD.
                     Idéalement, stocker directement une URL de type "https://www.youtube.com/embed/xxxxx". -->
                <iframe id="movie-trailer"
                  src="{{ $film->film_bande_annonce_url ?? 'https://www.youtube.com/embed/VIDEO_ID' }}"
                  title="Bande-annonce du film" loading="lazy" frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                  allowfullscreen></iframe>
              </div>
            </section>

            <!-- Fiche d’infos complémentaires (statique pour l’instant) -->
            <section class="movie-section movie-facts">
              <h2>Informations</h2>
              <ul class="facts-list">
                <li>
                  <span>Réalisateur :</span>
                  <span id="movie-director">Nom du réalisateur</span>
                </li>
                <li>
                  <span>Acteurs :</span>
                  <span id="movie-cast">Acteur 1, Acteur 2, Acteur 3</span>
                </li>
                <li>
                  <span>Production :</span>
                  <span id="movie-production">Nom du studio</span>
                </li>
                <li>
                  <span>Langues :</span>
                  <span id="movie-languages">Français, Anglais</span>
                </li>
                <li>
                  <span>Public :</span>
                  <span id="movie-certification">Tous publics</span>
                </li>
              </ul>
            </section>
          </aside>
        </section>
      </div>

    </main>
  </div>

  <!-- Même footer que sur la page d’accueil -->
  <footer class="footer">
    <p>&copy; 2025 FilmIQ. Tous droits réservés.</p>
    <div class="footer-links">
      <a href="#">À propos</a>
      <a href="#">Contact</a>
      <a href="#">Mentions légales</a>
    </div>
  </footer>
  <!-- Script dédié à la page fiche film -->
  <script src="{{ asset('assets/js/movie.js') }}"></script>
</body>

</html>