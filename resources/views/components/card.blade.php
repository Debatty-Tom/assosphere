<article class="group relative
            rounded-lg
            border border-[#19140020]
            bg-white
            p-5
            transition-all duration-300 ease-out
            hover:-translate-y-1
            hover:shadow-lg
            hover:border-[#19140040]">
    <h3 class="text-base font-semibold text-[#1b1b18] mb-2">
        {{ $title }}
    </h3>

    <p class="text-sm text-[#4a4a45] leading-relaxed">
        {{ $slot }}
    </p>
</article>

