<div
    class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 starting:opacity-0">
    <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl gap-12">
        <section class="flex flex-col gap-8">

            <div class="flex flex-col md:flex-row justify-between gap-6 lg:max-w-4xl lg:m-auto lg:mb-10 items-center">
                <div class="flex flex-col gap-2 order-2 md:order-1">
                    <h1 class="text-2xl font-semibold text-[#1b1b18] text-center md:text-left">
                        Créer votre organisation
                    </h1>
                    <p class="text-sm text-[#4a4a45] max-w-xl text-center md:text-left">
                        Renseignez les informations de base pour créer votre organisation
                        et commencer à utiliser Assosphere.
                    </p>
                </div>
                <x-logo-mid/>
            </div>

            <form method="POST" action="{{ auth()->guest() ? route('register.post') : route('register.new')}}"
                  class="flex flex-col gap-6">
                @csrf
                @guest
                    <fieldset>
                        <legend class="mb-2 text-gray-500">Votre compte</legend>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1 mb-2">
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
                                @error('firstname')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-1 mb-2">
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
                                @error('lastname')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-col gap-1 max-w-md mb-2">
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
                        @error('email')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror
                    </fieldset>
                @endguest
                <fieldset>
                    <legend class="mb-2 text-gray-500">Organisation</legend>
                    <div class="flex flex-col gap-1 max-w-md mb-2">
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
                    @error('organization_name')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                    <div class="flex flex-col gap-1 mb-2">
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
                </fieldset>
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
