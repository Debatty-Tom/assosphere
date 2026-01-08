<div
    class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
    <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl gap-12">
        <section class="flex flex-col gap-8">

            <div class="flex flex-col gap-2">
                <h1 class="text-2xl font-semibold text-[#1b1b18]">
                    Créer votre organisation
                </h1>
                <p class="text-sm text-[#4a4a45] max-w-xl">
                    Renseignez les informations de base pour créer votre organisation
                    et commencer à utiliser Assosphere.
                </p>
            </div>

            <form method="POST" action="{{ auth()->guest() ? route('register.post') : route('register.new')}}" class="flex flex-col gap-6">
                @csrf
                @guest
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label for="firstname" class="text-sm font-medium">
                                Prénom
                            </label>
                            <input
                                id="firstname"
                                name="firstname"
                                type="text"
                                value="{{ old('firstname') }}"
                                required
                                class="px-3 py-2 border border-[#19140035] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18]"
                            >
                        </div>

                        <div class="flex flex-col gap-1">
                            <label for="lastname" class="text-sm font-medium">
                                Nom
                            </label>
                            <input
                                id="lastname"
                                name="lastname"
                                type="text"
                                value="{{ old('lastname') }}"
                                required
                                class="px-3 py-2 border border-[#19140035] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18]"
                            >
                        </div>
                    </div>

                    <div class="flex flex-col gap-1 max-w-md">
                        <label for="email" class="text-sm font-medium">
                            Adresse email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            class="px-3 py-2 border border-[#19140035] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18]"
                        >
                    </div>
                @endguest
                <div class="flex flex-col gap-1 max-w-md">
                    <label for="organization_name" class="text-sm font-medium">
                        Nom de l’organisation
                    </label>
                    <input
                        id="organization_name"
                        name="organization_name"
                        type="text"
                        value="{{ old('organization_name') }}"
                        required
                        class="px-3 py-2 border border-[#19140035] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18]"
                    >
                </div>

                <div class="flex flex-col gap-1">
                    <label for="organization_description" class="text-sm font-medium">
                        Description de l’organisation
                    </label>
                    <textarea
                        id="organization_description"
                        name="organization_description"
                        rows="4"
                        class="px-3 py-2 border border-[#19140035] rounded-sm text-sm focus:outline-none focus:border-[#1b1b18]"
                        placeholder="Type d’événements, mission, public visé…"
                    >{{ old('organization_description') }}</textarea>
                </div>

                <div class="pt-4">
                    <button
                        type="submit"
                        class="px-6 py-2 rounded-sm bg-[#1b1b18] text-white text-sm hover:bg-black transition"
                    >
                        Créer mon organisation
                    </button>
                </div>
            </form>

        </section>
    </main>
</div>
