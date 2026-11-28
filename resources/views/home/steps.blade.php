{{--
    Section "Quatre étapes vers votre carrière créative", sur le modèle
    d'une maquette fournie : titre et sous-titre centrés, puis quatre
    étapes côte à côte (deux par ligne sur mobile), décalées en hauteur une
    sur deux. Chaque étape : icône dans une pastille vert citron cerclée de
    blanc (comme la pastille curseur du titre du hero), titre en Poppins,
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
            'icone' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0',
        ],
        [
            'titre' => __('Publiez vos projets'),
            'desc' => __('Montrez votre travail, recevez des likes et des commentaires de la communauté.'),
            'icone' => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5',
        ],
        [
            'titre' => __('Soyez repéré'),
            'desc' => __('Grimpez le classement et faites-vous remarquer par les recruteurs.'),
            'icone' => 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.562.562 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z',
        ],
        [
            'titre' => __('Décrochez des missions'),
            'desc' => __('Postulez aux missions freelance et soyez payé avec les moyens de paiement locaux.'),
            'icone' => 'M3.75 8.25h16.5a.75.75 0 01.75.75v9.75a1.5 1.5 0 01-1.5 1.5H4.5a1.5 1.5 0 01-1.5-1.5V9a.75.75 0 01.75-.75zM8.25 8.25V6A1.5 1.5 0 019.75 4.5h4.5A1.5 1.5 0 0115.75 6v2.25M3 13.5h18',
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
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-lime-300 text-gray-900 shadow-[0_12px_30px_-10px_rgba(163,230,53,0.9)] ring-4 ring-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="{{ $etape['icone'] }}" />
                        </svg>
                    </span>
                    <span class="sr-only">{{ __('Étape') }} {{ $i + 1 }} :</span>
                    <h3 class="mt-5 font-poppins text-base font-semibold text-gray-900">{{ $etape['titre'] }}</h3>
                    <p class="mt-2 max-w-[15rem] text-sm leading-relaxed text-gray-500">{{ $etape['desc'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
