<section id="tentang" class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <div class="space-y-8">
                <div class="inline-flex items-center space-x-3 mb-2">
                    <span class="h-[1px] w-8 bg-orange_wana"></span>
                    <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                        {{ app()->getLocale() === 'en' ? 'Not Just a Profile' : 'Bukan Sekadar Profil' }}
                    </span>
                </div>

                <h2 class="text-3xl md:text-5xl font-bold text-forest leading-tight">
                    {{ app()->getLocale() === 'en' ? 'About Us' : 'Tentang Kami' }}
                </h2>

                <blockquote class="pl-6 border-l-2 border-orange_wana text-xl md:text-2xl font-light italic text-gray-700 leading-relaxed">
                    {{ app()->getLocale() === 'en'
                        ? '"We believe: stories can save forests. Data can change policies. And small actions from youths, when done together, become a giant wave."'
                        : '"Kami percaya: cerita bisa menyelamatkan hutan. Data bisa mengubah kebijakan. Dan aksi kecil dari anak muda, jika dilakukan bersama, menjadi gelombang besar."' }}
                </blockquote>

                <div class="bg-forest text-white p-8 rounded-sm shadow-lg border-t-2 border-orange_wana mt-8">
                    <h3 class="text-orange_wana uppercase tracking-widest text-xs mb-3 font-semibold">
                        {{ app()->getLocale() === 'en' ? 'Our Mission' : 'Misi Kami' }}
                    </h3>
                    <p class="font-light text-lg leading-relaxed">
                        {{ app()->getLocale() === 'en'
                            ? 'To conserve forests and species, while opening up space for young and local voices to grow together.'
                            : 'Melestarikan hutan dan spesies, sekaligus membuka ruang bagi suara muda dan lokal untuk tumbuh bersama.' }}
                    </p>
                </div>
            </div>

            <div>
                <p class="text-gray-600 text-lg leading-relaxed mb-10 font-light">
                    {!! app()->getLocale() === 'en'
                        ? '<strong class="font-semibold text-forest">WAnA</strong> was founded by 12 Aceh youths tired of seeing deforested areas, hunted wildlife, and imported trash polluting islands. Thus, we chose to act through four strategic paths:'
                        : '<strong class="font-semibold text-forest">WAnA</strong> didirikan oleh 12 pemuda Aceh yang lelah melihat hutan gundul, satwa diburu, dan sampah kiriman mencemari pulau. Maka kami memilih bergerak di empat jalur strategis:' !!}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">

                    <div class="group flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center group-hover:border-orange_wana/50 group-hover:bg-orange_wana/5 transition-colors duration-300">
                            <svg class="w-5 h-5 text-orange_wana" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                            </svg>
                        </div>
                        <div class="pt-3">
                            <h4 class="text-forest font-medium tracking-wide">
                                {{ app()->getLocale() === 'en' ? 'Digital & Creative Campaigns' : 'Kampanye Digital & Kreatif' }}
                            </h4>
                        </div>
                    </div>

                    <div class="group flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center group-hover:border-orange_wana/50 group-hover:bg-orange_wana/5 transition-colors duration-300">
                            <svg class="w-5 h-5 text-orange_wana" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="pt-3">
                            <h4 class="text-forest font-medium tracking-wide">
                                {{ app()->getLocale() === 'en' ? 'Research & Education' : 'Riset & Edukasi' }}
                            </h4>
                        </div>
                    </div>

                    <div class="group flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center group-hover:border-orange_wana/50 group-hover:bg-orange_wana/5 transition-colors duration-300">
                            <svg class="w-5 h-5 text-orange_wana" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </div>
                        <div class="pt-3">
                            <h4 class="text-forest font-medium tracking-wide">
                                {{ app()->getLocale() === 'en' ? 'Land Restoration' : 'Restorasi Lahan' }}
                            </h4>
                        </div>
                    </div>

                    <div class="group flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center group-hover:border-orange_wana/50 group-hover:bg-orange_wana/5 transition-colors duration-300">
                            <svg class="w-5 h-5 text-orange_wana" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div class="pt-3">
                            <h4 class="text-forest font-medium tracking-wide text-sm sm:text-base">
                                {{ app()->getLocale() === 'en' ? 'Youth & Local Community Empowerment' : 'Pemberdayaan Pemuda & Komunitas Lokal' }}
                            </h4>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
