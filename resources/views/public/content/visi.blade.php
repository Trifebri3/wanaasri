<section id="visi-misi" class="py-24 bg-gray-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-orange_wana/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-forest/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-24">

            <div class="lg:col-span-5 relative">
                <div class="lg:sticky lg:top-32 space-y-8">
                    <div class="inline-flex items-center space-x-3 mb-2">
                        <span class="h-[1px] w-8 bg-orange_wana"></span>
                        <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                            {{ app()->getLocale() === 'en' ? 'Our Direction' : 'Arah Gerak Kami' }}
                        </span>
                    </div>

                    <h2 class="text-4xl md:text-5xl font-bold text-forest leading-tight">
                        Vision of <br><span class="text-orange_wana">WAnA</span>
                    </h2>

                    <div class="relative bg-white p-10 md:p-12 rounded-sm shadow-xl border-l-4 border-orange_wana z-10">
                        <svg class="absolute top-6 left-6 w-12 h-12 text-gray-100" fill="currentColor" viewBox="0 0 32 32">
                            <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                        </svg>
                        <p class="relative z-10 text-2xl md:text-3xl text-forest font-light leading-snug">
                            {{ app()->getLocale() === 'en'
                                ? 'Conserving Forests and Species through Empowerment and Engagement of Youth and Local Communities.'
                                : 'Melestarikan Hutan dan Spesies melalui Pemberdayaan dan Pelibatan Pemuda serta Komunitas Lokal.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <h2 class="text-3xl md:text-4xl font-bold text-forest mb-12 hidden lg:block">
                    Mission of WAnA
                </h2>
                <h2 class="text-3xl md:text-4xl font-bold text-forest mb-10 lg:hidden mt-8">
                    Mission of WAnA
                </h2>

                <div class="space-y-6">

                    <!-- Misi 01 -->
                    <div class="group relative bg-white p-8 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange_wana/30 transition-all duration-500 flex items-start gap-6 overflow-hidden">
                        <div class="absolute -right-2 -bottom-6 text-[120px] font-black text-gray-55 group-hover:text-orange_wana/5 transition-colors duration-500 z-0 select-none leading-none">01</div>
                        <div class="relative z-10 flex-shrink-0 w-14 h-14 bg-forest text-white rounded-sm flex items-center justify-center transform group-hover:-translate-y-1 group-hover:bg-orange_wana transition-all duration-300 shadow-md">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                            </svg>
                        </div>
                        <div class="relative z-10 pt-2">
                            <p class="text-lg md:text-xl text-gray-700 font-light leading-relaxed">
                                {!! app()->getLocale() === 'en'
                                    ? '<strong class="font-semibold text-forest group-hover:text-orange_wana transition-colors">Environmental Campaign</strong> and Education.'
                                    : '<strong class="font-semibold text-forest group-hover:text-orange_wana transition-colors">Kampanye dan Edukasi</strong> Lingkungan.' !!}
                            </p>
                        </div>
                    </div>

                    <!-- Misi 02 -->
                    <div class="group relative bg-white p-8 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange_wana/30 transition-all duration-500 flex items-start gap-6 overflow-hidden">
                        <div class="absolute -right-2 -bottom-6 text-[120px] font-black text-gray-55 group-hover:text-orange_wana/5 transition-colors duration-500 z-0 select-none leading-none">02</div>
                        <div class="relative z-10 flex-shrink-0 w-14 h-14 bg-forest text-white rounded-sm flex items-center justify-center transform group-hover:-translate-y-1 group-hover:bg-orange_wana transition-all duration-300 shadow-md">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.82 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.496 1.509 1.333 1.509 2.316V18" />
                            </svg>
                        </div>
                        <div class="relative z-10 pt-2">
                            <p class="text-lg md:text-xl text-gray-700 font-light leading-relaxed">
                                {{ app()->getLocale() === 'en'
                                    ? 'Providing space, knowledge, and skills needed to empower youth and turn ideas into action.'
                                    : 'Menyediakan ruang serta pengetahuan dan keterampilan yang dibutuhkan untuk memberdayakan pemuda dan mendorong ide menjadi aksi nyata.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Misi 03 -->
                    <div class="group relative bg-white p-8 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange_wana/30 transition-all duration-500 flex items-start gap-6 overflow-hidden">
                        <div class="absolute -right-2 -bottom-6 text-[120px] font-black text-gray-55 group-hover:text-orange_wana/5 transition-colors duration-500 z-0 select-none leading-none">03</div>
                        <div class="relative z-10 flex-shrink-0 w-14 h-14 bg-forest text-white rounded-sm flex items-center justify-center transform group-hover:-translate-y-1 group-hover:bg-orange_wana transition-all duration-300 shadow-md">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="relative z-10 pt-2">
                            <p class="text-lg md:text-xl text-gray-700 font-light leading-relaxed">
                                {{ app()->getLocale() === 'en'
                                    ? 'Developing natural potential into sustainable enterprises to improve community livelihood.'
                                    : 'Mengembangkan potensi alam menjadi usaha berkelanjutan untuk meningkatkan perekonomian masyarakat.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Misi 04 -->
                    <div class="group relative bg-white p-8 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange_wana/30 transition-all duration-500 flex items-start gap-6 overflow-hidden">
                        <div class="absolute -right-2 -bottom-6 text-[120px] font-black text-gray-55 group-hover:text-orange_wana/5 transition-colors duration-500 z-0 select-none leading-none">04</div>
                        <div class="relative z-10 flex-shrink-0 w-14 h-14 bg-forest text-white rounded-sm flex items-center justify-center transform group-hover:-translate-y-1 group-hover:bg-orange_wana transition-all duration-300 shadow-md">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <div class="relative z-10 pt-2">
                            <p class="text-lg md:text-xl text-gray-700 font-light leading-relaxed">
                                {{ app()->getLocale() === 'en'
                                    ? 'Restoration and prevention against exploitative interventions that damage natural ecosystems.'
                                    : 'Restorasi dan Pencegahan terhadap intervensi eksploitatif yang merusak ekosistem alam.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Misi 05 -->
                    <div class="group relative bg-white p-8 rounded-sm shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange_wana/30 transition-all duration-500 flex items-start gap-6 overflow-hidden">
                        <div class="absolute -right-2 -bottom-6 text-[120px] font-black text-gray-55 group-hover:text-orange_wana/5 transition-colors duration-500 z-0 select-none leading-none">05</div>
                        <div class="relative z-10 flex-shrink-0 w-14 h-14 bg-forest text-white rounded-sm flex items-center justify-center transform group-hover:-translate-y-1 group-hover:bg-orange_wana transition-all duration-300 shadow-md">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                            </svg>
                        </div>
                        <div class="relative z-10 pt-2">
                            <p class="text-lg md:text-xl text-gray-700 font-light leading-relaxed">
                                {{ app()->getLocale() === 'en'
                                    ? 'Building cross-sector collaboration to strengthen environmental protection movements.'
                                    : 'Membangun Kolaborasi lintas sektor untuk memperkuat gerakan perlindungan lingkungan.' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
