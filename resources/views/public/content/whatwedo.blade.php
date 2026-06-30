<section id="fokus" class="py-24 bg-gray-50 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16 max-w-3xl mx-auto">
            <div class="inline-flex items-center justify-center space-x-3 mb-4">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                    What We Do
                </span>
                <span class="h-[1px] w-8 bg-orange_wana"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-bold text-forest">
                {{ app()->getLocale() === 'en' ? 'What We Do?' : 'Apa yang Kami Lakukan?' }}
            </h2>
            <p class="mt-4 text-gray-500 font-light text-lg">
                {{ app()->getLocale() === 'en' ? 'Our focus areas to conserve nature and empower communities.' : 'Fokus pergerakan kami untuk melestarikan alam dan memberdayakan komunitas.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10">

            <div class="group relative bg-white p-10 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 hover:-translate-y-1 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange_wana to-orange_wana/50 transform -translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>

                <div class="w-14 h-14 bg-forest/5 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6 text-forest group-hover:text-orange_wana transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-forest mb-4 group-hover:text-orange_wana transition-colors duration-300">
                    {{ app()->getLocale() === 'en' ? 'Creative Digital Campaigns' : 'Kampanye Digital Kreatif' }}
                </h3>
                <p class="text-gray-600 font-light leading-relaxed">
                    {{ app()->getLocale() === 'en' 
                        ? 'Fighting exploitation of nature through stories, photos, videos, petitions, and paintings. Not just posts, but a movement.' 
                        : 'Melawan eksploitasi alam lewat cerita, foto, video, petisi, hingga lukisan. Bukan sekadar postingan, tapi gerakan.' }}
                </p>
            </div>

            <div class="group relative bg-white p-10 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 hover:-translate-y-1 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange_wana to-orange_wana/50 transform -translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>

                <div class="w-14 h-14 bg-forest/5 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6 text-forest group-hover:text-orange_wana transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 12h7.5M12 12v.25c0 1.243-.495 2.435-1.376 3.315-1.04.935-2.227 1.815-3.374 2.685M12 12V4.5m0 0a3.75 3.75 0 0 1 3.75 3.75V12m-3.75-7.5a3.75 3.75 0 0 0-3.75 3.75V12" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-forest mb-4 group-hover:text-orange_wana transition-colors duration-300">
                    {{ app()->getLocale() === 'en' ? 'Ecosystem Restoration' : 'Restorasi Ekosistem' }}
                </h3>
                <p class="text-gray-600 font-light leading-relaxed">
                    {{ app()->getLocale() === 'en' 
                        ? 'Focusing on mangrove forests in Subulussalam & East Aceh. We plant, nurture, and restore.' 
                        : 'Fokus pada hutan mangrove di Subulussalam & Aceh Timur. Kami menanam, merawat, dan memulihkan.' }}
                </p>
            </div>

            <div class="group relative bg-white p-10 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 hover:-translate-y-1 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange_wana to-orange_wana/50 transform -translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>

                <div class="w-14 h-14 bg-forest/5 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6 text-forest group-hover:text-orange_wana transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-forest mb-4 group-hover:text-orange_wana transition-colors duration-300">
                    {{ app()->getLocale() === 'en' ? 'Research & Education' : 'Riset & Edukasi' }}
                </h3>
                <p class="text-gray-600 font-light leading-relaxed">
                    {{ app()->getLocale() === 'en' 
                        ? 'Knowledge is the first step. We provide the latest data on forests, species, and local wisdom.' 
                        : 'Pengetahuan adalah langkah awal. Kami menyediakan data terbaru tentang hutan, spesies, dan kearifan lokal.' }}
                </p>
            </div>

            <div class="group relative bg-white p-10 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 hover:-translate-y-1 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange_wana to-orange_wana/50 transform -translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>

                <div class="w-14 h-14 bg-forest/5 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6 text-forest group-hover:text-orange_wana transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-forest mb-4 group-hover:text-orange_wana transition-colors duration-300">
                    {{ app()->getLocale() === 'en' ? 'Community Empowerment' : 'Pemberdayaan Komunitas' }}
                </h3>
                <p class="text-gray-600 font-light leading-relaxed">
                    {{ app()->getLocale() === 'en' 
                        ? 'Products based on non-timber forest products: honey, mangrove tea, crafts. Boosting economy while keeping nature sustainable.' 
                        : 'Produk berbasis hasil hutan non-kayu: madu, teh mangrove, kerajinan. Ekonomi naik, alam tetap lestari.' }}
                </p>
            </div>

        </div>
    </div>
</section>
