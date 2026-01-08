<header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
    @if (Route::has('login'))
        <nav class="flex items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 font-semibold text-[#1b1b18] text-sm">
                <img
                    src="{{ asset('images/logo.svg') }}"
                    alt="Assosphere"
                    class="h-6 w-auto"
                >
                <span class="hidden sm:inline">
                    Assosphere
                </span>
            </a>

            <div class="flex items-center gap-4">
                @auth
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                        Voir mon organisation
                    </a>

                    <a
                        href="{{ route('register.show') }}"
                        class="px-5 py-2 rounded-sm bg-[#1b1b18] text-white text-sm hover:bg-black transition">
                        Créer une nouvelle organisation
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                        Se connecter
                    </a>

                    <a
                        href="{{ route('register.show') }}"
                        class="px-5 py-2 rounded-sm bg-[#1b1b18] text-white text-sm hover:bg-black transition">
                        Créer une organisation
                    </a>
                @endauth
            </div>
        </nav>
    @endif
</header>
