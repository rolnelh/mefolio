{{--
    Appel à l'action final de l'accueil, sur le modèle d'une maquette
    fournie, aux couleurs de la DA (titre Poppins, bouton vert citron) :
    petit libellé, titre "Prêt à booster votre visibilité ?", phrase
    d'accroche, puis un "réseau" d'avatars (cercles reliés par des lignes
    en pointillés, avec quelques bulles de messages posées sur les liens),
    puis les deux boutons.

    Le réseau est dessiné dans un repère en pourcentages : chaque point de
    $reseauPoints a une position (x, y en %) utilisée à la fois pour placer
    l'avatar (left/top) et pour tracer les lignes du SVG (viewBox 0 0 100
    100, étiré sur toute la zone). Pour déplacer un cercle, changer ses
    coordonnées ; les lignes suivent.

    Avatars : les cinq illustrations 3D de public/images/avatars/
    (avatar-1 à avatar-5, fournies par le propriétaire), réutilisées en
    boucle pour remplir tous les cercles. Aucune variable externe requise.
--}}
@php
    $reseauPoints = [
        ['x' => 26, 'y' => 12], ['x' => 46, 'y' => 24], ['x' => 13, 'y' => 42],
        ['x' => 33, 'y' => 56], ['x' => 6, 'y' => 78], ['x' => 23, 'y' => 92],
        ['x' => 42, 'y' => 90], ['x' => 61, 'y' => 40], ['x' => 74, 'y' => 16],
        ['x' => 55, 'y' => 74], ['x' => 81, 'y' => 50], ['x' => 92, 'y' => 80],
        ['x' => 68, 'y' => 94],
    ];
    // Liens entre points (indices dans $reseauPoints) et leur couleur.
    $reseauLiens = [
        [0, 1, '#a3e635'], [2, 1, '#d1d5db'], [0, 6, '#d1d5db'], [3, 5, '#a3e635'],
        [4, 5, '#d1d5db'], [8, 7, '#d1d5db'], [7, 9, '#a3e635'], [9, 10, '#d1d5db'],
        [10, 8, '#a3e635'], [10, 11, '#d1d5db'], [9, 12, '#d1d5db'],
    ];
    // Bulles posées sur les liens (position en %, texte, icône).
    $reseauBulles = [
        ['x' => 30, 'y' => 30, 'texte' => __('Superbe identité visuelle !'), 'icone' => 'M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3H14zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3', 'mobile' => true],
        ['x' => 68, 'y' => 60, 'texte' => __('Mission : site vitrine'), 'icone' => 'M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a1 1 0 00-1 1v11a2 2 0 002 2h14a2 2 0 002-2V8a1 1 0 00-1-1zM10 5h4v2h-4V5z', 'mobile' => true],
        ['x' => 42, 'y' => 74, 'texte' => __('Nouveau projet publié'), 'icone' => 'M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'mobile' => false],
    ];
    $photoPoint = fn (int $i) => asset('images/avatars/avatar-' . (($i % 5) + 1) . '.webp');
    // Couleur de l'anneau de chaque photo, aux couleurs de la DA.
    $anneaux = ['ring-lime-300', 'ring-gray-900', 'ring-white', 'ring-lime-300', 'ring-gray-200'];
@endphp

<style>
    .reseau-point { animation: reseau-flotte 6s ease-in-out infinite; animation-delay: var(--d, 0s); }
    @keyframes reseau-flotte { 50% { transform: translate(-50%, calc(-50% - 6px)); } }
    @media (prefers-reduced-motion: reduce) { .reseau-point { animation: none; } }
</style>

<div class="mx-auto mt-24 max-w-5xl text-center">
    <p class="text-xs font-medium text-gray-400">{{ __('Rejoignez la communauté Mefolio') }}</p>
    <h2 class="mx-auto mt-3 max-w-2xl font-poppins text-3xl sm:text-4xl font-medium tracking-tight leading-tight text-gray-900">
        {{ __('Prêt à booster votre visibilité ?') }}
    </h2>
    <p class="mx-auto mt-4 max-w-md px-4 font-poppins text-sm text-gray-500">
        {{ __('Rejoignez la communauté des créatifs qui transforment leur passion en carrière sur Mefolio.') }}
    </p>

    {{-- Réseau de créatifs --}}
    <div class="relative mx-auto mt-10 h-[300px] sm:h-[420px]" aria-hidden="true">
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none" fill="none">
            @foreach ($reseauLiens as [$a, $b, $couleur])
                @php
                    $pa = $reseauPoints[$a];
                    $pb = $reseauPoints[$b];
                    // Point de contrôle décalé pour une courbe douce.
                    $cx = ($pa['x'] + $pb['x']) / 2 + ($pb['y'] - $pa['y']) * 0.25;
                    $cy = ($pa['y'] + $pb['y']) / 2 - ($pb['x'] - $pa['x']) * 0.25;
                @endphp
                <path d="M{{ $pa['x'] }} {{ $pa['y'] }} Q{{ $cx }} {{ $cy }} {{ $pb['x'] }} {{ $pb['y'] }}"
                    stroke="{{ $couleur }}" stroke-width="2" stroke-dasharray="2 5" stroke-linecap="round" vector-effect="non-scaling-stroke" />
            @endforeach
        </svg>

        @foreach ($reseauPoints as $i => $point)
            <img src="{{ $photoPoint($i) }}" alt=""
                class="reseau-point absolute h-9 w-9 sm:h-14 sm:w-14 rounded-full bg-white object-cover shadow-md ring-[3px] {{ $anneaux[$i % count($anneaux)] }}"
                style="left: {{ $point['x'] }}%; top: {{ $point['y'] }}%; transform: translate(-50%, -50%); --d: {{ ($i % 5) * 0.7 }}s;">
        @endforeach

        @foreach ($reseauBulles as $bulle)
            <span class="absolute {{ $bulle['mobile'] ? 'flex' : 'hidden sm:flex' }} -translate-x-1/2 -translate-y-1/2 items-center gap-2 whitespace-nowrap rounded-xl bg-white px-3 py-2 sm:px-4 sm:py-2.5 text-[11px] sm:text-sm font-medium text-gray-800 shadow-[0_10px_25px_-10px_rgba(17,24,39,0.3)] ring-1 ring-gray-900/5"
                style="left: {{ $bulle['x'] }}%; top: {{ $bulle['y'] }}%;">
                {{ $bulle['texte'] }}
                <svg class="h-4 w-4 shrink-0 text-lime-500" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $bulle['icone'] }}" /></svg>
            </span>
        @endforeach
    </div>

    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-3 px-4">
        <a href="{{ route(auth()->check() ? 'dashboard' : 'register') }}"
            class="inline-flex items-center rounded-full bg-lime-300 px-6 py-3 text-sm font-semibold text-gray-900 shadow-[0_8px_24px_-8px_rgba(163,230,53,0.9)] hover:bg-lime-200 transition">
            {{ __('Créer mon profil') }}
        </a>
        <a href="mailto:contact@mefolio.com"
            class="inline-flex items-center gap-1.5 rounded-full bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-900/10 hover:ring-gray-900/20 transition">
            {{ __("Contacter l'équipe") }} <span aria-hidden="true">→</span>
        </a>
    </div>
</div>
