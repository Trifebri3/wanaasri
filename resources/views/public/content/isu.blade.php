<section id="isu" class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-20 max-w-3xl mx-auto relative z-10">
            <div class="inline-flex items-center justify-center space-x-3 mb-4">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                    {{ app()->getLocale() === 'en' ? 'Call to Action' : 'Panggilan Aksi' }}
                </span>
                <span class="h-[1px] w-8 bg-orange_wana"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-bold text-forest leading-tight">
                {{ app()->getLocale() === 'en' ? 'Strategic Issues We Raise' : 'Isu Strategis yang Kami Angkat' }}
            </h2>
            <p class="mt-6 text-gray-600 font-light text-lg leading-relaxed">
                {{ app()->getLocale() === 'en'
                    ? 'We move not just seeing problems as numbers, but as a call to real action for the future of Aceh.'
                    : 'Kami bergerak tidak hanya melihat masalah sebagai angka, melainkan sebagai panggilan untuk bertindak nyata demi masa depan Aceh.' }}
            </p>
        </div>

        <!-- Deforestation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20 items-center mb-24 lg:mb-32">
            <div class="space-y-6 order-2 md:order-1">
                <div class="flex items-center space-x-4 text-forest">
                    <svg class="w-8 h-8 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12h19.5m-19.5 0A8.25 8.25 0 0 1 12 3.75a8.25 8.25 0 0 1 8.25 8.25M2.25 12a8.25 8.25 0 0 0 16.5 0" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-9-9h18" />
                    </svg>
                    <h3 class="text-2xl md:text-3xl font-bold leading-snug">
                        {!! app()->getLocale() === 'en' ? 'Forest Loss & <br>Climate Change' : 'Hilangnya Hutan & <br>Perubahan Iklim' !!}
                    </h3>
                </div>
                <p class="text-gray-600 font-light text-lg leading-relaxed">
                    {{ app()->getLocale() === 'en'
                        ? 'Aceh loses tens of thousands of hectares of forest due to illegal palm oil expansion. This worsens the global climate crisis. We urge the government to take firm legal action.'
                        : 'Aceh kehilangan puluhan ribu hektar hutan akibat ekspansi perkebunan sawit ilegal. Kondisi ini memperburuk krisis iklim global. Kami mendorong pemerintah bertindak tegas menegakkan hukum.' }}
                </p>
                <a href="#" class="inline-flex items-center space-x-2 text-sm font-semibold text-orange_wana group">
                    <span>{{ app()->getLocale() === 'en' ? 'Read More' : 'Baca Selengkapnya' }}</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
            <div class="relative order-1 md:order-2 group">
                <div class="aspect-[4/3] rounded-sm overflow-hidden shadow-2xl border border-gray-100">
                    <img src="https://images.unsplash.com/photo-1611270418597-a6c77f4b7271?q=80&w=800&auto=format&fit=crop" alt="Deforestasi Hutan" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                </div>
                <div class="absolute -bottom-4 -left-4 w-24 h-24 border-b-2 border-l-2 border-orange_wana opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-bl-sm"></div>
            </div>
        </div>

        <!-- Wildlife trade -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20 items-center mb-24 lg:mb-32">
            <div class="relative group">
                <div class="aspect-[4/3] rounded-sm overflow-hidden shadow-2xl border border-gray-100">
                    <img src="https://images.unsplash.com/photo-1549113645-037130a84594?q=80&w=800&auto=format&fit=crop" alt="Harimau Sumatra" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                </div>
                <div class="absolute -top-4 -right-4 w-24 h-24 border-t-2 border-r-2 border-orange_wana opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-tr-sm"></div>
            </div>
            <div class="space-y-6">
                <div class="flex items-center space-x-4 text-forest">
                    <svg class="w-8 h-8 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <h3 class="text-2xl md:text-3xl font-bold leading-snug">
                        {!! app()->getLocale() === 'en' ? 'Wildlife Poaching & <br>Illegal Trade' : 'Perburuan & <br>Perdagangan Satwa Liar' !!}
                    </h3>
                </div>
                <p class="text-gray-600 font-light text-lg leading-relaxed">
                    {{ app()->getLocale() === 'en'
                        ? 'The Leuser Ecosystem is the last home where tigers, elephants, rhinos, and orangutans coexist in the wild. Yet, they continue to be poached for trade. We campaign to protect them.'
                        : 'Ekosistem Leuser adalah rumah terakhir bagi harimau, gajah, badak, dan orangutan yang hidup berdampingan di alam liar. Namun, mereka terus diburu untuk diperdagangkan. Kami berkampanye untuk melindungi mereka.' }}
                </p>
                <a href="#" class="inline-flex items-center space-x-2 text-sm font-semibold text-orange_wana group">
                    <span>{{ app()->getLocale() === 'en' ? 'Read More' : 'Baca Selengkapnya' }}</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
        </div>

        <!-- Waste pollution -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20 items-center mb-24 lg:mb-32">
            <div class="space-y-6 order-2 md:order-1">
                <div class="flex items-center space-x-4 text-forest">
                    <svg class="w-8 h-8 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    <h3 class="text-2xl md:text-3xl font-bold leading-snug">
                        {!! app()->getLocale() === 'en' ? 'Imported Debris & <br>Waste on Nasi Island' : 'Sampah Kiriman <br>di Pulau Nasi' !!}
                    </h3>
                </div>
                <p class="text-gray-600 font-light text-lg leading-relaxed">
                    {{ app()->getLocale() === 'en'
                        ? 'Plastic waste from various countries pollutes the coast of Nasi Island. Local residents are not the cause, yet they bear the consequences. It is time we take collective responsibility for clean oceans.'
                        : 'Sampah plastik dari berbagai negara mencemari pesisir Pulau Nasi. Penduduk lokal bukan penyebabnya, namun mereka menanggung dampaknya. Saatnya kita bertanggung jawab bersama demi kebersihan laut.' }}
                </p>
                <a href="#" class="inline-flex items-center space-x-2 text-sm font-semibold text-orange_wana group">
                    <span>{{ app()->getLocale() === 'en' ? 'Read More' : 'Baca Selengkapnya' }}</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
            <div class="relative order-1 md:order-2 group">
                <div class="aspect-[4/3] rounded-sm overflow-hidden shadow-2xl border border-gray-100">
                    <img src="https://images.unsplash.com/photo-1621451537084-482c73073a0f?q=80&w=800&auto=format&fit=crop" alt="Pencemaran Sampah Laut" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 border-b-2 border-r-2 border-orange_wana opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-br-sm"></div>
            </div>
        </div>

        <!-- Youth Potential -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20 items-center bg-forest text-white p-12 lg:p-20 rounded-sm shadow-xl relative overflow-hidden">
            <div class="relative group">
                <div class="aspect-square rounded-sm overflow-hidden shadow-2xl border border-white/10">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=800&auto=format&fit=crop" alt="Anak Muda Aceh Bergerak" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-80 group-hover:opacity-100">
                </div>
                 <div class="absolute -top-4 -left-4 w-24 h-24 border-t-2 border-l-2 border-orange_wana opacity-70 group-hover:opacity-100 transition-opacity duration-500 rounded-tl-sm z-10"></div>
            </div>

            <div class="space-y-6 relative z-10">
                <div class="flex items-center space-x-4 text-orange_wana">
                    <svg class="w-8 h-8 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-3.833-6.24H17.5m-15 0h2.125a4.125 4.125 0 002.307-7.568 4.124 4.124 0 016.942 2.307c0 1.285-.58 2.434-1.493 3.197m-5.022 5.022h5.022m0 0a5.53 5.53 0 01-5.022-5.022m5.022 5.022a5.53 5.53 0 00-5.022-5.022" />
                    </svg>
                    <h3 class="text-2xl md:text-3xl font-bold leading-snug text-white">
                        {!! app()->getLocale() === 'en' ? 'Aceh Youth <br>(Tremendous Potential)' : 'Anak Muda Aceh <br>(Potensi Luar Biasa)' !!}
                    </h3>
                </div>
                <p class="text-gray-300 font-light text-lg leading-relaxed">
                    {{ app()->getLocale() === 'en'
                        ? 'More than 125,000 youths in Banda Aceh alone have tremendous potential to be change agents. We facilitate them with space, training, and real actions for a sustainable environmental future.'
                        : 'Lebih dari 125.000 anak muda di Banda Aceh saja memiliki potensi luar biasa untuk menjadi agen perubahan. Kami memfasilitasi mereka dengan ruang, pelatihan, dan aksi nyata demi masa depan lingkungan yang berkelanjutan.' }}
                </p>
                <a href="#dampak" class="inline-flex items-center space-x-2 text-sm font-semibold text-orange_wana group bg-white/5 px-6 py-3 rounded-full hover:bg-orange_wana/10 transition-colors border border-white/5 hover:border-orange_wana/20 shadow-md">
                    <span>{{ app()->getLocale() === 'en' ? 'View Our Action Impact' : 'Lihat Dampak Aksi Kami' }}</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
             <div class="absolute inset-0 bg-forest_light/30 z-0"></div>
        </div>

    </div>
</section>
