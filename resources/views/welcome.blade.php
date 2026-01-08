<x-layout>
    <div
        class="flex mt-8 justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <main class="flex w-full flex-col lg:max-w-4xl gap-12">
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

            <section>
                <h2 class="text-2xl mb-4">Features</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <x-card title="Projets & éditions">
                        Organisez vos événements sous forme de projets et d’éditions récurrentes.
                    </x-card>

                    <x-card title="Gestion des tâches">
                        Attribuez et suivez les tâches liées aux projets, éditions et membres.
                    </x-card>

                    <x-card title="Membres & rôles">
                        Gérez les membres, bénévoles et niveaux de responsabilité au sein de l’organisation.
                    </x-card>

                    <x-card title="Ressources matérielles">
                        Inventoriez le matériel, organisez-le par catégories et lieux de stockage.
                    </x-card>

                    <x-card title="Notes & sondages">
                        Centralisez les informations et facilitez les décisions collectives.
                    </x-card>

                    <x-card title="Vue d’ensemble">
                        Consultez l’état global des projets, des ressources et des comptes.
                    </x-card>
                </div>
            </section>
        </main>
    </div>
</x-layout>
