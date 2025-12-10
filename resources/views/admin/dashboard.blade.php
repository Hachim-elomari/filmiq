<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>FilmIQ - Administration</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<div class="container">
    <main class="main-content">
        <div class="admin-container">

            <div class="admin-header">
                <div>
                    <h1 class="admin-title">Administration FilmIQ</h1>
                    <p class="admin-subtitle">Gestion des utilisateurs et modération des avis</p>
                </div>

                <div class="admin-header-right">
                    <div class="admin-user-chip">
                        <div class="admin-avatar">
                            {{ strtoupper(mb_substr(auth()->user()->user_pseudo, 0, 1)) }}
                        </div>
                        <div class="admin-user-text">
                            <span class="admin-user-label">Connecté en tant que</span>
                            <span class="admin-user-name">{{ auth()->user()->user_pseudo }}</span>
                        </div>
                        <span class="badge {{ auth()->user()->user_role === 'ADMIN' ? 'badge-role-admin' : 'badge-role-member' }}">
                            {{ auth()->user()->user_role }}
                        </span>
                    </div>

                    <a href="{{ route('home') }}" class="admin-back-link">← Retour au site</a>
                </div>
            </div>

            {{-- Messages de succès / erreur --}}
            <div class="flash-messages">
                @if(session('success'))
                    <div class="flash-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="flash-error">{{ session('error') }}</div>
                @endif
            </div>

            <div class="admin-sections">

                {{-- Bloc derniers avis (EN HAUT) --}}
                <section class="admin-card">
                    <h2>Derniers avis</h2>

                    <div class="avis-list">
                        @forelse($avis as $item)
                            <div class="avis-item">
                                <div class="avis-header">
                                    <div>
                                        <strong>{{ $item->user_pseudo }}</strong>
                                        <span class="avis-film">sur <em>{{ $item->film_titre }}</em></span>
                                    </div>
                                    <div class="avis-meta">
                                        Note : {{ $item->avis_note }}/5 ·
                                        {{ \Carbon\Carbon::parse($item->avis_date_creation)->format('d/m/Y') }}
                                    </div>
                                </div>
                                <p class="review-text">
                                    {{ $item->avis_commentaire ?? 'Pas de commentaire.' }}
                                </p>
                                <form method="POST"
                                      action="{{ route('admin.avis.delete', $item->avis_id) }}"
                                      onsubmit="return confirm('Supprimer cet avis ?');">
                                    @csrf
                                    <button type="submit" class="btn-admin btn-delete">
                                        <span class="icon-trash">🗑</span> Supprimer l’avis
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p>Aucun avis récent.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Bloc utilisateurs (EN DESSOUS) --}}
                <section class="admin-card">
                    <h2>Utilisateurs</h2>
                    <table class="users-table">
                        <thead>
                        <tr>
                            <th>Pseudo</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            @php
                                $isActive = $user->user_etat_compte === 'Activé';
                            @endphp
                            <tr class="user-row {{ $isActive ? 'user-active' : 'user-inactive' }}">
                                <td>{{ $user->user_pseudo }}</td>
                                <td>{{ $user->user_email }}</td>
                                <td>
                                    @if($user->user_role === 'ADMIN')
                                        <span class="badge badge-role-admin">ADMIN</span>
                                    @else
                                        <span class="badge badge-role-member">MEMBER</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isActive)
                                        <span class="badge badge-status-active">Activé</span>
                                    @else
                                        <span class="badge badge-status-inactive">Désactivé</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Activer / Désactiver --}}
                                    <form class="admin-actions-form" method="POST"
                                          action="{{ route('admin.users.toggleStatus', $user->user_id) }}">
                                        @csrf
                                        <button type="submit" class="btn-admin btn-toggle-status">
                                            {{ $isActive ? 'Désactiver' : 'Réactiver' }}
                                        </button>
                                    </form>

                                    {{-- Promouvoir / Rétrograder --}}
                                    @if(auth()->id() !== $user->user_id)
                                        <form class="admin-actions-form" method="POST"
                                              action="{{ route('admin.users.toggleRole', $user->user_id) }}">
                                            @csrf
                                            <button type="submit" class="btn-admin btn-toggle-role">
                                                {{ $user->user_role === 'ADMIN' ? 'Mettre MEMBER' : 'Mettre ADMIN' }}
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Supprimer (avec icône corbeille rouge) --}}
                                    @if(auth()->id() !== $user->user_id)
                                        <form class="admin-actions-form" method="POST"
                                              action="{{ route('admin.users.delete', $user->user_id) }}"
                                              onsubmit="return confirm('Supprimer ce compte ? Cette action est irréversible.');">
                                            @csrf
                                            <button type="submit" class="btn-admin btn-delete" title="Supprimer le compte">
                                                <span class="icon-trash">🗑</span>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </section>

            </div>

        </div>
    </main>
</div>
</body>
</html>
