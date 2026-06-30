<footer class="bg-forest text-gray-300 pt-16 pb-8 relative" id="kontak">
    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-forest via-orange_wana/50 to-forest"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

            <div class="space-y-6">
                <div class="inline-block bg-white/5 p-2 rounded border border-white/10 backdrop-blur-sm">
                    <img class="h-10 w-auto opacity-90 hover:opacity-100 transition-opacity" src="{{ asset('images/logo.png') }}" alt="WAnA Logo">
                </div>
                <p class="text-sm text-gray-400 leading-relaxed pr-4 font-light">
                    {{ app()->getLocale() === 'en'
                        ? 'Aceh youth movement for forest preservation, wildlife protection, land restoration, and local community empowerment for a sustainable planet.'
                        : 'Gerakan anak muda Aceh untuk kampanye pelestarian hutan, satwa liar, restorasi lahan, serta pemberdayaan komunitas lokal demi keberlanjutan alam.' }}
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-6 text-white tracking-wide">Get in Touch</h3>

                <div class="space-y-6 font-light">
                    <div>
                        <h4 class="text-orange_wana uppercase tracking-widest text-xs mb-2 font-medium">Careline</h4>
                        <div class="flex flex-col space-y-1">
                            <a href="tel:+6281263388499" class="hover:text-white transition duration-300 text-sm">
                                +62 812 6338 8499
                            </a>
                            <a href="tel:+6282277288472" class="hover:text-white transition duration-300 text-sm">
                                +62 822 7728 8472
                            </a>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-orange_wana uppercase tracking-widest text-xs mb-2 font-medium">Email</h4>
                        <a href="mailto:wanaasriofficial@gmail.com" class="hover:text-white transition duration-300 text-sm">
                            wanaasriofficial@gmail.com
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-6 text-transparent md:text-forest tracking-wide select-none">Social</h3>

                <div class="space-y-6 font-light md:-mt-2">
                    <div>
                        <h4 class="text-orange_wana uppercase tracking-widest text-xs mb-2 font-medium">Instagram</h4>
                        <a href="https://instagram.com/wanaasri.id" target="_blank" rel="noopener noreferrer" class="hover:text-white transition duration-300 text-sm block">
                            @wanaasri.id
                        </a>
                    </div>

                    <div>
                        <h4 class="text-orange_wana uppercase tracking-widest text-xs mb-2 font-medium">LinkedIn</h4>
                        <a href="#" target="_blank" rel="noopener noreferrer" class="hover:text-white transition duration-300 text-sm block">
                            Warna Asri Untuk Alam
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-16 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center text-gray-500 text-xs font-light">
            <p>&copy; {{ date('Y') }} Warna Asri Untuk Alam. All rights reserved.</p>
        </div>
    </div>
</footer>
