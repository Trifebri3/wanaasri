<section id="program" class="py-24 bg-gray-50 relative">
    <span id="proyek" class="sr-only"></span>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center mb-16 max-w-3xl mx-auto">
            <div class="inline-flex items-center space-x-3 mb-4">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                    {{ app()->getLocale() === 'en' ? 'Flagship Projects' : 'Proyek Unggulan' }}
                </span>
                <span class="h-[1px] w-8 bg-orange_wana"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-bold text-forest leading-tight mb-6">
                {{ app()->getLocale() === 'en' ? 'Our Flagship Projects' : 'Proyek Unggulan Kami' }}
            </h2>
            <p class="text-lg text-gray-600 font-light leading-relaxed">
                {{ app()->getLocale() === 'en' ? 'Stories from the field that warm the heart. This is proof that good intentions, when worked on together, will always find their way.' : 'Cerita dari lapangan yang membuat hati hangat. Ini adalah bukti bahwa niat baik, jika dikerjakan bersama, akan selalu menemukan jalannya.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($programs as $item)
                <div class="group bg-white rounded-sm shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 overflow-hidden flex flex-col">
                    <div class="relative h-56 overflow-hidden bg-gray-200">
                        <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2 rounded-sm shadow-sm text-forest group-hover:text-orange_wana transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </div>
                    </div>
                    <div class="p-6 md:p-8 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-forest mb-3 group-hover:text-orange_wana transition-colors">{{ $item->title }}</h3>
                        <p class="text-gray-600 font-light text-sm mb-6 flex-grow leading-relaxed">
                            {{ $item->description }}
                        </p>
                        <div class="bg-forest/5 border-l-2 border-orange_wana p-4 rounded-r-sm">
                            <span class="text-[10px] font-bold uppercase text-orange_wana tracking-widest block mb-1">
                                {{ app()->getLocale() === 'en' ? 'Impact' : 'Dampak' }}: <span class="font-extrabold">{{ $item->impact_value }}</span>
                            </span>
                            <p class="text-sm text-forest font-medium leading-snug">{{ $item->impact_label }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
