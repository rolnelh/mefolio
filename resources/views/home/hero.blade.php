{{--
    Section hero de la page d'accueil, sur le modèle d'une maquette fournie :
      - fond clair avec une trame de lignes fines ;
      - titre centré avec deux éléments glissés entre les mots : une
        pastille vert citron avec une icône de curseur après "valorisez",
        et une pilule noire avec des icônes de design (plume, palette)
        après "talents africains" ; la fin du titre en italique d'accent
        (font-accent = Playfair Display italique) ; titre et sous-titre en
        Poppins (font-poppins), comme la maquette ;
      - sous-titre, bouton vert citron + bouton secondaire, preuve sociale
        (avatars : photo du créatif, sinon public/images/avatar.webp) ;
      - rangée de quatre cartes inclinées à bord blanc qui se chevauchent,
        chacune avec une image (public/images/hero/, fournies par le
        propriétaire), un libellé et un lien : Missions, Challenges,
        Portfolio, Talent of the Week.

    Variables attendues (fournies par home.blade.php) :
    - $heroCreatifs  Collection  Créatifs avec une vraie photo : avatars de la
                                  preuve sociale.
    - $creatifCount  int         Nombre total de créatifs actifs.
--}}
@php
    $heroAvatars = $heroCreatifs->take(4);

    // Quatre cartes qui résument ce qu'on fait sur Mefolio, chacune avec
    // une image (public/images/hero/), un libellé et un lien vers sa page.
    $heroCartes = [
        ['libelle' => __('Missions'), 'image' => 'images/hero/missions.webp', 'href' => route('missions.index')],
        ['libelle' => 'Challenges', 'image' => 'images/hero/challenges.webp', 'href' => route('challenges.index')],
        ['libelle' => __('Portfolio'), 'image' => 'images/hero/portfolio.webp', 'href' => route('projects.index')],
        ['libelle' => 'Talent of the Week', 'image' => 'images/hero/talent.webp', 'href' => route('talentoftheweek.index')],
    ];
    // Inclinaison et décalage vertical de chaque carte, de gauche à droite.
    $heroPoses = [
        '--t: rotate(-9deg) translateY(18px);',
        '--t: rotate(5deg) translateY(-6px);',
        '--t: rotate(-4deg) translateY(4px);',
        '--t: rotate(8deg) translateY(-10px);',
    ];
@endphp

<style>
    .hero-apparition {
        opacity: 0;
        transform: translateY(14px);
        animation: hero-apparition 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        animation-delay: var(--d, 0ms);
    }

    @keyframes hero-apparition {
        to { opacity: 1; transform: none; }
    }

    .hero-trame {
        background-image:
            linear-gradient(to right, rgba(17, 24, 39, 0.05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(17, 24, 39, 0.05) 1px, transparent 1px);
        background-size: 64px 64px;
        -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 40%, transparent 80%);
        mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 40%, transparent 80%);
    }

    .hero-carte {
        opacity: 0;
        transform: var(--t) translateY(80px);
        animation: hero-carte 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        animation-delay: var(--d, 0ms);
    }

    @keyframes hero-carte {
        to { opacity: 1; transform: var(--t); }
    }

    .hero-carte:hover { z-index: 20; }
    .hero-carte:hover > span { transform: translateY(-10px) scale(1.03); }

    @media (prefers-reduced-motion: reduce) {
        .hero-apparition {
            animation: none;
            opacity: 1;
            transform: none;
        }
        .hero-carte { animation: none; opacity: 1; transform: var(--t); }
    }
</style>

<section class="relative overflow-hidden bg-[#FAFAF8] pt-10 sm:pt-16 pb-16 sm:pb-20">

    {{-- Trame de lignes fines --}}
    <div class="hero-trame pointer-events-none absolute inset-0" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto max-w-5xl px-6 text-center">

        <h1 class="hero-apparition font-poppins text-[2.3rem] sm:text-5xl lg:text-[3.6rem] font-medium tracking-tight text-gray-900 leading-[1.12]" style="--d: 150ms">
            {{ __('Découvrez, valorisez') }}
            <span class="inline-flex h-[0.8em] w-[0.8em] -mt-[0.15em] items-center justify-center rounded-full bg-lime-300 align-middle ring-4 ring-white shadow-md" aria-hidden="true">
                <svg class="h-[0.42em] w-[0.42em] text-gray-900" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4.2 2.6a.9.9 0 011.02-.2l15.3 6.6a.9.9 0 01-.08 1.69l-6.15 1.98-1.98 6.15a.9.9 0 01-1.69.08L4 3.62a.9.9 0 01.2-1.02z" />
                </svg>
            </span>
            {{ __('et recrutez') }}
            <span class="font-accent italic font-normal tracking-normal">{{ __('les talents africains') }}</span>
            <span class="inline-flex h-[0.8em] w-[1.9em] -mt-[0.15em] items-center justify-center gap-[0.12em] rounded-full bg-gray-900 align-middle ring-4 ring-white shadow-md" aria-hidden="true">
                {{-- Plume de dessin vectoriel + règle : icône "design" --}}
                <svg class="h-[0.42em] w-[0.42em] text-lime-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 19l7-7 3 3-7 7-3-3z" /><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" /><path d="M2 2l7.586 7.586" /><circle cx="11" cy="11" r="2" />
                </svg>
                <svg class="h-[0.42em] w-[0.42em] text-white" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="13.5" cy="6.5" r="1.5" /><circle cx="17.5" cy="10.5" r="1.5" /><circle cx="8.5" cy="7.5" r="1.5" /><circle cx="6.5" cy="12.5" r="1.5" />
                    <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.65-.75 1.65-1.69 0-.44-.18-.84-.44-1.13-.29-.29-.44-.65-.44-1.13a1.64 1.64 0 011.67-1.67h2c3.05 0 5.56-2.5 5.56-5.55C21.97 6.01 17.46 2 12 2z" />
                </svg>
            </span>
        </h1>

        <p class="hero-apparition font-poppins mt-6 mx-auto max-w-xl text-sm sm:text-base text-gray-500 leading-relaxed" style="--d: 300ms">
            {{ __('Mefolio aide les créatifs africains à construire leur portfolio, trouver des missions et se connecter à une communauté qui valorise leur travail.') }}
        </p>

        @php
            $boutonPrincipal = 'inline-flex items-center justify-center gap-2 rounded-full bg-lime-300 hover:bg-lime-200 px-6 py-3 text-sm font-semibold text-gray-900 shadow-[0_8px_24px_-8px_rgba(163,230,53,0.9)] transition-all hover:-translate-y-0.5 active:scale-95';
            $boutonSecondaire = 'inline-flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-900/10 hover:ring-gray-900/20 transition-all hover:-translate-y-0.5';
        @endphp
        <div class="hero-apparition mt-9 flex flex-col sm:flex-row items-center justify-center gap-3" style="--d: 450ms">
            @guest
                <a href="{{ route('register') }}" class="w-full sm:w-auto {{ $boutonPrincipal }}">{{ __('Créer mon profil') }}</a>
            @endguest

            @auth
                @php
                    $creatif = Auth::user()->creatif;
                    // Même règle de complétion que dans dashboard.blade.php et
                    // navigation.blade.php — voir le commentaire à cet endroit.
                    $profilComplet =
                        $creatif &&
                        $creatif->nom &&
                        $creatif->prenom &&
                        $creatif->specialite &&
                        $creatif->localisation &&
                        $creatif->bio &&
                        $creatif->portfolio_url &&
                        $creatif->photo;
                @endphp
                @if ($profilComplet)
                    <a href="{{ route('projets.create') }}" class="w-full sm:w-auto {{ $boutonPrincipal }}">{{ __('Partager un projet') }}</a>
                @else
                    <a href="{{ route('creatifs.edit') }}" class="w-full sm:w-auto {{ $boutonPrincipal }}">{{ __('Compléter mon profil') }}</a>
                @endif
            @endauth

            <a href="{{ route('projects.index') }}" class="w-full sm:w-auto {{ $boutonSecondaire }}">
                {{ __('Explorer les projets') }}
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9" />
                </svg>
            </a>
        </div>

        {{-- Preuve sociale --}}
        @if ($creatifCount > 0)
            <div class="hero-apparition mt-7 flex items-center justify-center gap-3" style="--d: 600ms">
                @if ($heroAvatars->count())
                    <div class="flex -space-x-2">
                        @foreach ($heroAvatars as $hc)
                            {{-- Photo du créatif, ou l'avatar générique du site si elle est absente ou ne charge pas --}}
                            <img src="{{ $hc->photo ?: asset('images/avatar.webp') }}" alt="{{ trim($hc->prenom . ' ' . $hc->nom) }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/avatar.webp') }}'"
                                class="h-7 w-7 rounded-full bg-gray-200 object-cover ring-2 ring-[#FAFAF8]">
                        @endforeach
                    </div>
                @endif
                <p class="text-xs text-gray-500">
                    <span class="font-semibold text-gray-900">{{ number_format($creatifCount) }}</span>
                    {{ trans_choice('créatif africain|créatifs africains', $creatifCount) }}
                    {{ __('nous ont déjà rejoints') }}
                </p>
            </div>
        @endif
    </div>

    {{-- Rangée de cartes inclinées : Portfolio, Missions, Challenges, Talent of the Week --}}
    <div class="relative z-0 mx-auto mt-14 sm:mt-16 flex max-w-5xl justify-center px-4">
        @foreach ($heroCartes as $i => $carte)
            <a href="{{ $carte['href'] }}" class="hero-carte relative block {{ $i > 0 ? '-ml-6 sm:-ml-8' : '' }} {{ $i >= 3 ? 'hidden sm:block' : '' }}"
                style="{{ $heroPoses[$i] }} --d: {{ 600 + $i * 120 }}ms; z-index: {{ $i + 1 }};">
                <span class="relative block h-36 w-36 sm:h-52 sm:w-52 lg:h-60 lg:w-60 overflow-hidden rounded-[28px] bg-white p-2 shadow-[0_25px_50px_-20px_rgba(17,24,39,0.45)] transition-transform duration-500">
                    <img src="{{ asset($carte['image']) }}" alt="" class="h-full w-full rounded-[22px] object-cover">
                    <span class="absolute bottom-4 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-white px-3 py-1.5 text-[11px] sm:text-xs font-semibold text-gray-900 shadow-md">{{ $carte['libelle'] }}</span>
                </span>
            </a>
        @endforeach
    </div>
</section>
