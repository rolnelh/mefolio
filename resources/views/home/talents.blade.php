{{--
    Section "Nos talents créatifs" : grille de cartes profil x-creatif-card
    (photo qui déborde en haut, nom, profession, bio tronquée, bouton "Voir
    le profil"), en alternant les trois tons de la DA (sombre, vert citron,
    clair).

    Variables attendues : $creatifs (Collection, injectée par
    HomeController).
--}}

<section class="bg-white py-20 md:py-28 overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h2 class="text-3xl md:text-4xl font-semibold tracking-tight leading-tight">
                    <span class="text-gray-900">{{ __('Nos talents') }}</span>
                    <span class="text-gray-400">{{ __('créatifs') }}</span>
                </h2>
                <p class="mt-3 max-w-md text-gray-500">
                    {{ __("L'élite de notre communauté. Des esprits audacieux qui repoussent les limites du possible.") }}
                </p>
            </div>
            <a href="{{ route('creatifs.index') }}"
                class="inline-flex items-center gap-2 self-start md:self-auto rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 ring-1 ring-gray-900/10 hover:ring-gray-900/25 transition">
                {{ __("Voir tout l'écosystème") }} <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-6">
            @foreach ($creatifs as $i => $creatif)
                <x-creatif-card :creatif="$creatif" :ton="$i % 3" />
            @endforeach
        </div>
    </div>
</section>
