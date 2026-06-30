<section class="relative min-h-[90vh] flex items-center overflow-hidden bg-forest">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/gambar1.png') }}" alt="Hutan Aceh" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-forest via-forest/80 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-forest/70"></div>
    </div>

    <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-orange_wana/0 via-orange_wana/40 to-orange_wana/0 hidden md:block z-10"></div>

    <div class="container mx-auto px-6 md:px-12 relative z-10">
        <div class="max-w-4xl">
            <div class="inline-flex items-center space-x-3 mb-6">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs md:text-sm font-semibold uppercase">
                    {{ app()->getLocale() === 'en' ? 'Aceh Youth Movement' : 'Gerakan Anak Muda Aceh' }}
                </span>
            </div>

            <h1 class="text-4xl md:text-7xl font-bold text-white leading-tight mb-6">
                Warna Asri Untuk <br class="hidden md:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-orange_wana/70">Alam (WAnA)</span>
            </h1>

            <p class="text-gray-300 text-lg md:text-xl leading-relaxed mb-10 max-w-2xl font-light">
                {{ app()->getLocale() === 'en' 
                    ? 'Welcome to the space where forests speak, youth take action, and communities are empowered. We invite the younger generation to take charge of the future of their environment.' 
                    : 'Selamat datang di ruang di mana hutan bersuara, anak muda bergerak, dan komunitas diberdayakan. Kami mengajak generasi muda mengambil alih masa depan alamnya.' }}
            </p>

            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a href="#proyek" class="group relative px-8 py-4 bg-forest border border-orange_wana/30 text-white font-semibold rounded-sm overflow-hidden transition-all duration-500 hover:border-orange_wana">
                    <span class="relative z-10 italic">Impact Report 2022–2023</span>
                    <div class="absolute inset-0 bg-orange_wana translate-y-[101%] group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                </a>

                <div class="flex items-center space-x-3 text-gray-400 group cursor-pointer">
                    <div class="w-10 h-10 rounded-full border border-white/10 flex items-center justify-center group-hover:border-orange_wana/50 transition-colors">
                        <svg class="w-4 h-4 fill-current text-white" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"/></svg>
                    </div>
                    <span class="text-sm font-medium tracking-wide group-hover:text-white transition-colors uppercase">
                        {{ app()->getLocale() === 'en' ? 'Watch Our Journey' : 'Tonton Perjalanan Kami' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 hidden md:flex flex-col items-center space-y-2 opacity-50 z-10">
        <span class="text-[10px] text-white uppercase tracking-[0.3em]">Scroll</span>
        <div class="w-[1px] h-12 bg-gradient-to-b from-orange_wana to-transparent"></div>
    </div>
</section>
