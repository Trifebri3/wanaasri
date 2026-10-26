<footer class="text-gray-300 pt-16 pb-8 relative" style="background-color: #365e3e;" id="kontak-footer">
    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-[#d97d25]/50 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">

            <!-- Col 1: Brand & Powered by -->
            <div class="md:col-span-5 space-y-6">
                <a href="{{ route('home') }}" class="inline-block">
                    <img class="h-11 w-auto opacity-95 hover:opacity-100 transition-opacity" src="{{ asset('images/logo.png') }}" alt="WAnA Logo">
                </a>
                
                <p class="text-sm text-gray-300 leading-relaxed font-light pr-4">
                    {{ app()->getLocale() === 'en'
                        ? 'Youth movement for forest preservation, wildlife protection, land restoration, and community empowerment for a sustainable planet.'
                        : 'Gerakan orang muda untuk kampanye pelestarian hutan, perlindungan satwa liar, restorasi ekosistem, serta pemberdayaan masyarakat lokal demi keberlanjutan bumi.' }}
                </p>

                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-[#d97d25]">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Stand for Environmental Action</span>
                </div>

                <!-- Powered By -->
                <div class="pt-4 border-t border-white/10 space-y-2.5">
                    <p class="text-[10px] font-semibold text-gray-400 tracking-[0.25em] uppercase">
                        POWERED BY
                    </p>
                    <div class="flex items-center space-x-4 py-1">
                        <a href="https://community.siyota.org" target="_blank" rel="noopener noreferrer" class="inline-flex items-center group" title="The Community Space by YOTA">
                            <img class="h-6 w-auto brightness-0 invert opacity-80 group-hover:opacity-100 transition-opacity" src="{{ asset('images/csyota.webp') }}" alt="The Community Space by YOTA">
                        </a>
                        <div class="h-5 w-px bg-white/20"></div>
                        <a href="https://siyota.org" target="_blank" rel="noopener noreferrer" class="inline-flex items-center group" title="Yota Adiwidya Center">
                            <img class="h-7 w-auto brightness-0 invert opacity-80 group-hover:opacity-100 transition-opacity" src="{{ asset('images/siyota-logo.png') }}" alt="Yota Adiwidya Center">
                        </a>
                    </div>
                    <p class="text-[11px] text-gray-400 leading-relaxed font-light">
                        {{ app()->getLocale() === 'en'
                            ? 'Social initiative of Yayasan Yota Wujudkan Asa in technology & local wisdom.'
                            : 'Inisiatif sosial Yayasan Yota Wujudkan Asa dalam bidang teknologi & kearifan lokal.' }}
                    </p>
                </div>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="md:col-span-3 space-y-4">
                <h3 class="text-xs font-bold text-white uppercase tracking-widest text-[#d97d25]">Navigasi</h3>
                <ul class="space-y-2.5 text-sm font-light text-gray-400">
                    <li><a href="{{ route('public.tentang') }}" class="hover:text-white transition">Tentang WAnA</a></li>
                    <li><a href="{{ route('public.program') }}" class="hover:text-white transition">Program & Isu Strategis</a></li>
                    <li><a href="{{ route('public.galeri.index') }}" class="hover:text-white transition">Album Foto Kegiatan</a></li>
                    <li><a href="{{ route('public.kegiatan') }}" class="hover:text-white transition">Rekam Jejak Aksi</a></li>
                    <li><a href="{{ route('public.mitra') }}" class="hover:text-white transition">Mitra & Kolaborasi</a></li>
                    <li><a href="{{ route('public.tim') }}" class="hover:text-white transition">Tim Pengurus</a></li>
                    <li><a href="{{ route('public.berita.index') }}" class="hover:text-white transition">Kabar Berita & Opini</a></li>
                </ul>
            </div>

            <!-- Col 3: Kontak & Secretariat -->
            <div class="md:col-span-4 space-y-4">
                <h3 class="text-xs font-bold text-white uppercase tracking-widest text-[#d97d25]">Hubungi Kami</h3>
                <div class="space-y-3 font-light text-sm text-gray-300">
                    <div>
                        <span class="block text-[11px] uppercase tracking-wider text-gray-500 font-medium">Email Resmi</span>
                        <a href="mailto:wanaasriofficial@gmail.com" class="hover:text-[#d97d25] transition text-white font-medium block mt-0.5">wanaasriofficial@gmail.com</a>
                    </div>
                    <div>
                        <span class="block text-[11px] uppercase tracking-wider text-gray-500 font-medium">Sekretariat</span>
                        <p class="text-gray-300 text-xs font-light mt-0.5">Banda Aceh, Aceh — Indonesia</p>
                    </div>
                    <div>
                        <span class="block text-[11px] uppercase tracking-wider text-gray-500 font-medium">Media Sosial</span>
                        <div class="flex items-center space-x-4 mt-1.5">
                            <a href="https://instagram.com/wanaasri.id" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#d97d25]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.919-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                <span>@wanaasri.id</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-14 pt-6 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center text-gray-500 text-xs font-light gap-3">
            <p>&copy; {{ date('Y') }} Warna Asri Untuk Alam (WAnA). Hak Cipta Dilindungi.</p>
            <p class="text-gray-400">Gerakan Konservasi Kolaboratif & Restorasi Alam</p>
        </div>
    </div>
</footer>

