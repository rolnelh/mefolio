{{--
    Section "Quatre étapes vers votre carrière créative", sur le modèle
    d'une maquette fournie : titre et sous-titre centrés, puis quatre
    étapes côte à côte (deux par ligne sur mobile), décalées en hauteur une
    sur deux. Chaque étape : icône 3D (public/images/etapes/, fournies par
    le propriétaire) dans un cercle blanc cerclé de vert citron, titre en Poppins,
    courte description. Titre de section en Poppins avec la fin en
    italique d'accent (font-accent), comme le hero. Pas de tirets entre
    les étapes (demande du propriétaire).
    Aucune variable externe requise.
--}}
@php
    $etapes = [
        [
            'titre' => __('Créez votre profil'),
            'desc' => __('Renseignez votre spécialité, votre bio et votre portfolio en quelques minutes.'),
            'image' => 'images/etapes/profil.webp',
        ],
        [
            'titre' => __('Publiez vos projets'),
            'desc' => __('Montrez votre travail, recevez des likes et des commentaires de la communauté.'),
            'image' => 'images/etapes/projets.webp',
        ],
        [
            'titre' => __('Soyez repéré'),
            'desc' => __('Grimpez le classement et faites-vous remarquer par les recruteurs.'),
            'image' => 'images/etapes/repere.webp',
        ],
        [
            'titre' => __('Décrochez des missions'),
            'desc' => __('Postulez aux missions freelance et soyez payé avec les moyens de paiement locaux.'),
            'image' => 'images/etapes/missions.webp',
        ],
    ];
@endphp

<section class="bg-[#FAFAF8] py-24 px-6">
    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="font-poppins text-3xl md:text-4xl font-medium tracking-tight text-gray-900">
                {{ __('Quatre étapes vers votre') }}
                <span class="font-accent italic font-normal tracking-normal">{{ __('carrière créative') }}</span>
            </h2>
            <p class="mx-auto mt-4 max-w-lg text-sm text-gray-500 leading-relaxed">
                {{ __('De votre profil à vos premières missions, Mefolio vous accompagne à chaque étape.') }}
            </p>
        </div>

        <ol class="mt-16 grid grid-cols-2 gap-x-6 gap-y-12 lg:grid-cols-4 lg:gap-x-10">
            @foreach ($etapes as $i => $etape)
                <li class="flex flex-col items-center text-center {{ $i % 2 === 1 ? 'mt-10 lg:mt-20' : '' }}">
                    <span class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-full bg-white shadow-[0_12px_30px_-10px_rgba(163,230,53,0.9)] ring-4 ring-lime-300">
                        <img src="{{ asset($etape['image']) }}" alt="" class="h-[4.25rem] w-[4.25rem] object-contain mix-blend-multiply">
                    </span>
                    <span class="sr-only">{{ __('Étape') }} {{ $i + 1 }} :</span>
                    <h3 class="mt-5 font-poppins text-base font-semibold text-gray-900">{{ $etape['titre'] }}</h3>
                    <p class="mt-2 max-w-[15rem] text-sm leading-relaxed text-gray-500">{{ $etape['desc'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
