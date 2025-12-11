<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FilmIQ - Films et Séries</title>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
  <div class="container">

    <!-- Barre latérale -->
    <aside class="sidebar">
      <h2>🎬 Genres</h2>
      <ul>
        {{-- Lien "Tous les genres" --}}
        <li>
          <a href="{{ route('home') }}"
            style="color: {{ empty($genreId) ? '#ffca2c' : '#ffffff' }}; text-decoration:none;">
            Tous
          </a>
        </li>

        @foreach($genres as $genre)
          <li>
            <a href="{{ route('home', ['genre' => $genre->genre_id, 'q' => $search]) }}"
              style="color: {{ (int) $genreId === $genre->genre_id ? '#ffca2c' : '#ffffff' }}; text-decoration:none;">
              {{ $genre->genre_nom }}
            </a>
          </li>
        @endforeach
      </ul>
    </aside>


    <!-- Contenu principal -->
    <main class="main-content">

      <!-- Barre supérieure avec recherche et bouton -->
      <div class="top-bar">
        <form class="search-bar" method="GET" action="{{ route('home') }}">
          {{-- On conserve le genre sélectionné quand on cherche --}}
          @if(!empty($genreId))
            <input type="hidden" name="genre" value="{{ $genreId }}">
          @endif

          <input type="text" name="q" placeholder="Rechercher un film ou une série..." value="{{ $search ?? '' }}" />
          <button type="submit">🔍</button>
        </form>

        <div class="auth-buttons">

          @auth

            <a href="{{ url('/mon-compte') }}" class="user-badge-container">
              <div class="user-badge">
                <span class="user-avatar">
                  {{ strtoupper(substr(auth()->user()->user_pseudo, 0, 1)) }}
                </span>

                <div class="user-info">
                  <span class="user-text">Connecté en tant que</span>
                  <span class="user-name">{{ auth()->user()->user_pseudo }}</span>
                </div>
              </div>
            </a>

            @if(auth()->user()->user_role === 'ADMIN')
              <a href="{{ route('admin.dashboard') }}" class="admin-link">
                Panneau Admin
              </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
              @csrf
              <button type="submit" class="login-btn">
                Déconnexion
              </button>
            </form>

          @else

            <button class="login-btn">
              <a href="{{ route('register') }}" style="color:#1e1e1e;">Inscription</a>
            </button>
            <button class="login-btn">
              <a href="{{ route('login') }}" style="color:#1e1e1e;">Connexion</a>
            </button>

          @endauth

        </div>



      </div>

      <!-- Section des films/séries -->
      <section class="movies-grid">
        <div class="movies-series">
          <h2>Films</h2>

          @if($films->isEmpty())
            <p style="color:#aaa; margin-top:10px;">
              @if($search || $genreId)
                Aucun film trouvé pour ces critères.
              @else
                Aucun film disponible pour le moment.
              @endif
            </p>
          @else
            @foreach($films as $film)
              <a href="{{ route('films.show', $film->film_id) }}" style="text-decoration:none; color:inherit;">
                <div class="movie-card" data-id="{{ $film->film_id }}">
                  <img class="affiche-movie" src="{{ asset($film->film_affiche_url) }}"
                    alt="Affiche {{ $film->film_titre }}" />
                  <h3>{{ $film->film_titre }}</h3>
                  <p>⭐ {{ $film->film_note_moyenne }}
                    @if($film->film_date_sortie)
                      | {{ \Illuminate\Support\Str::of($film->film_date_sortie)->substr(0, 4) }}
                    @endif
                  </p>
                </div>
              </a>
            @endforeach
          @endif
        </div>




        <div class="movies-series">
          <h2>Séries</h2>

          @if($series->isEmpty())
            <p style="color:#aaa; margin-top:10px;">
              @if($search || $genreId)
                Aucune série trouvée pour ces critères.
              @else
                Aucune série disponible pour le moment.
              @endif
            </p>
          @else
            @foreach($series as $serie)
              <a href="{{ route('films.show', $serie->film_id) }}" style="text-decoration:none; color:inherit;">
                <div class="movie-card" data-id="{{ $serie->film_id }}">
                  <img class="affiche-movie" src="{{ asset($serie->film_affiche_url) }}"
                    alt="Affiche {{ $serie->film_titre }}" />
                  <h3>{{ $serie->film_titre }}</h3>
                  <p>⭐ {{ $serie->film_note_moyenne }}
                    @if($serie->film_date_sortie)
                      | {{ \Illuminate\Support\Str::of($serie->film_date_sortie)->substr(0, 4) }}
                    @endif
                  </p>
                </div>
              </a>
            @endforeach
          @endif
        </div>



      </section>


    </main>
  </div>
  <footer class="footer">
    <p>&copy; 2025 FilmIQ. Tous droits réservés.</p>
    <div class="footer-links">
      <a href="#">À propos</a>
      <a href="#">Contact</a>
      <a href="#">Mentions légales</a>
    </div>
  </footer>
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>