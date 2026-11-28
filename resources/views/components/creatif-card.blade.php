{{--
    Carte profil d'un créatif (accueil, section "Nos talents", et page
    /creatifs), sur le modèle d'une maquette fournie, aux couleurs de la DA
    Mefolio :
      - photo de profil en haut, qui déborde au-dessus de la carte ;
      - en bas : prénom et nom, profession (specialite), extrait de bio
        tronqué sur deux lignes, bouton "Voir le profil".
    Une seule palette pour toutes les cartes, celle du hero : carte
    blanche bordée, texte foncé, bouton vert citron. Le parent doit laisser
    ~4 rem au-dessus de la carte (la carte réserve elle-même cette place
    avec pt-16).

    Props : creatif (modèle Creatif).
--}}
@props(['creatif'])

@php
    $styles = [
        'carte' => 'bg-white text-gray-900 ring-1 ring-gray-900/10',
        'meta' => 'text-gray-500',
        'bio' => 'text-gray-500',
        'bouton' => 'bg-lime-300 text-gray-900 hover:bg-lime-200',
        'anneau' => 'ring-white',
    ];
    $nomComplet = trim(($creatif->prenom ?? '') . ' ' . ($creatif->nom ?? '')) ?: __('Créatif');
    $profil = route('creatifs.show', $creatif->slug);
@endphp

<div class="group relative pt-16">
    <div class="relative flex h-full flex-col rounded-[28px] px-6 pb-6 pt-20 shadow-[0_20px_40px_-24px_rgba(17,24,39,0.35)] transition-transform duration-300 group-hover:-translate-y-1 {{ $styles['carte'] }}">

        {{-- Photo qui déborde en haut --}}
        <a href="{{ $profil }}" class="absolute left-6 -top-14 block" tabindex="-1" aria-hidden="true">
            @if ($creatif->photo)
                <img src="{{ $creatif->photo }}" alt="" loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('images/avatar.webp') }}'"
                    class="h-32 w-32 rounded-[26px] object-cover shadow-xl ring-4 {{ $styles['anneau'] }} transition-transform duration-500 group-hover:-translate-y-1 group-hover:-rotate-2">
            @else
                <span class="flex h-32 w-32 items-center justify-center rounded-[26px] bg-gradient-to-br from-gray-700 to-gray-900 font-poppins text-4xl font-semibold text-lime-300 shadow-xl ring-4 {{ $styles['anneau'] }}">
                    {{ strtoupper(mb_substr($creatif->prenom ?: ($creatif->nom ?: '?'), 0, 1)) }}
                </span>
            @endif
        </a>

        <h3 class="font-poppins text-lg font-semibold leading-tight">
            <a href="{{ $profil }}" class="hover:underline">{{ $nomComplet }}</a>
        </h3>
        <p class="mt-1 text-xs font-medium {{ $styles['meta'] }}">{{ $creatif->specialite ?: __('Créatif') }}</p>
        @if ($creatif->bio)
            <p class="mt-3 line-clamp-2 text-sm leading-relaxed {{ $styles['bio'] }}">{{ $creatif->bio }}</p>
        @endif

        <div class="mt-auto pt-5">
            <a href="{{ $profil }}"
                class="inline-flex items-center gap-1.5 rounded-full px-5 py-2.5 text-xs font-semibold transition {{ $styles['bouton'] }}">
                {{ __('Voir le profil') }} <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</div>
