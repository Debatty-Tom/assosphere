<x-layout>
    <div
        class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl gap-12">

            <section class="flex flex-col gap-6">
                <h1 class="text-3xl lg:text-4xl font-semibold text-[#1b1b18]">
                    Le mini-ERP pour les ASBL de l’événementiel
                </h1>

                <p class="text-base text-[#4a4a45] leading-relaxed max-w-2xl">
                    Assosphere aide les associations à structurer leur organisation
                    en centralisant les événements, les membres et les ressources
                    dans un seul outil simple et accessible.
                </p>

                <div class="flex gap-3">
                    @auth
                        <a href="{{ route('login') }}"
                           class="px-5 py-2 rounded-sm border border-[#19140035] text-sm hover:border-[#1915014a] transition">
                            Voir mon organisation
                        </a>
                        <a href="{{ route('register.show') }}"
                           class="px-5 py-2 rounded-sm bg-[#1b1b18] text-white text-sm hover:bg-black transition">
                            Créer une nouvelle organisation
                        </a>
                    @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2 rounded-sm border border-[#19140035] text-sm hover:border-[#1915014a] transition">
                        Se connecter
                    </a>
                    <a href="{{ route('register.show') }}"
                       class="px-5 py-2 rounded-sm bg-[#1b1b18] text-white text-sm hover:bg-black transition">
                        Créer une organisation
                    </a>
                    @endauth
                </div>
            </section>

            <section class="grid grid-cols-3 sm:grid-cols-3 gap-4">
                <div class="border border-[#19140020] rounded-sm p-5 flex flex-col gap-2">
                    <h3 class="font-medium text-sm">
                        📅 Gestion des événements
                    </h3>
                    <p class="text-sm text-[#4a4a45]">
                        Planifiez, organisez et suivez vos événements sans outils dispersés.
                    </p>
                </div>

                <div class="border border-[#19140020] rounded-sm p-5 flex flex-col gap-2">
                    <h3 class="font-medium text-sm">
                        👥 Membres & bénévoles
                    </h3>
                    <p class="text-sm text-[#4a4a45]">
                        Centralisez les informations et améliorez la coordination interne.
                    </p>
                </div>

                <div class="border border-[#19140020] rounded-sm p-5 flex flex-col gap-2">
                    <h3 class="font-medium text-sm">
                        📊 Vision globale
                    </h3>
                    <p class="text-sm text-[#4a4a45]">
                        Gardez une vue claire sur l’activité et l’organisation de votre ASBL.
                    </p>
                </div>
            </section>
        </main>
    </div>
</x-layout>
