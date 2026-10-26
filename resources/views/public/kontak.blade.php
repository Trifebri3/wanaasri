@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Contact WAnA - Official Inquiries' : 'Hubungi Kami - Warna Asri untuk Alam (WAnA)')

@section('content')

<!-- Page Hero Header (Clean, Elegant, Dominasi Putih & Aksen Hijau WAnA) -->
<div class="relative bg-white pt-32 pb-16 sm:pb-20 border-b border-gray-100 overflow-hidden">
    <!-- Subtle Nature Background Watermark -->
    <div class="absolute inset-0 pointer-events-none opacity-[0.03]" style="background-image: url('{{ asset('images/gambar1.png') }}'); background-size: cover; background-position: center;"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center space-x-3 mb-4">
            <span class="h-[1.5px] w-8 bg-[#d97d25]"></span>
            <span class="text-[#d97d25] tracking-[0.25em] text-xs font-bold uppercase">
                {{ app()->getLocale() === 'en' ? 'Get In Touch' : 'Terhubung Bersama WAnA' }}
            </span>
            <span class="h-[1.5px] w-8 bg-[#d97d25]"></span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#365e3e] tracking-tight leading-tight mb-4">
            {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Hubungi Kami' }}
        </h1>

        <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-light leading-relaxed">
            {{ app()->getLocale() === 'en'
                ? 'We welcome inquiries, collaboration proposals, scientific research partnerships, and community initiatives.'
                : 'Kami terbuka untuk dialog, inisiasi kemitraan strategis, kolaborasi riset, serta dukungan gerakan konservasi berbasis alam bersama Anda.' }}
        </p>
    </div>
</div>

<!-- Main Contact Section (Clean 2-Column Layout like ekonomimembumi.co/id/kontak) -->
<section class="py-20 sm:py-28 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-10 p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm flex items-center gap-3 shadow-sm">
                <svg class="w-6 h-6 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            <!-- Left Column: Official Contact Information (Only Official Email, Location, Social Media) -->
            <div class="lg:col-span-5 space-y-8">
                
                <div>
                    <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">SEKRETARIAT & KOMUNIKASI</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#365e3e] leading-tight mb-4">
                        Mari Membangun Sinergi untuk Kelestarian Alam
                    </h2>
                    <p class="text-sm text-gray-600 font-light leading-relaxed">
                        Silakan hubungi sekretariat Warna Asri Untuk Alam (WAnA) melalui alamat surel resmi atau formulir pesan yang tersedia. Tim kami akan segera menanggapi korespondensi Anda.
                    </p>
                </div>

                <div class="space-y-5">
                    
                    <!-- Official Email Card -->
                    <div class="p-6 rounded-2xl bg-white border border-gray-200 shadow-sm hover:border-[#365e3e]/40 transition duration-300 flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-gray-400 font-bold mb-1">Email Resmi</span>
                            <a href="mailto:wanaasriofficial@gmail.com" class="text-base font-bold text-[#365e3e] hover:text-[#d97d25] transition break-all block">
                                wanaasriofficial@gmail.com
                            </a>
                            <p class="text-xs text-gray-500 font-light mt-1">Korespondensi umum, permohonan data, & kemitraan.</p>
                        </div>
                    </div>

                    <!-- Secretariat Location Card -->
                    <div class="p-6 rounded-2xl bg-white border border-gray-200 shadow-sm hover:border-[#365e3e]/40 transition duration-300 flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-gray-400 font-bold mb-1">Pusat Gerakan & Operasional</span>
                            <div class="text-sm font-bold text-gray-800">
                                Banda Aceh, Aceh — Indonesia
                            </div>
                            <p class="text-xs text-gray-500 font-light mt-1">Mencakup wilayah kerja di Lanskap Ekosistem Leuser & Pesisir Aceh.</p>
                        </div>
                    </div>

                    <!-- Official Social Media Card -->
                    <div class="p-6 rounded-2xl bg-white border border-gray-200 shadow-sm hover:border-[#365e3e]/40 transition duration-300 flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.919-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <div>
                            <span class="block text-xs uppercase tracking-wider text-gray-400 font-bold mb-1">Kanal Resmi Instagram</span>
                            <a href="https://instagram.com/wanaasri.id" target="_blank" rel="noopener noreferrer" class="text-base font-bold text-[#365e3e] hover:text-[#d97d25] transition block">
                                @wanaasri.id
                            </a>
                            <p class="text-xs text-gray-500 font-light mt-1">Pembaruan kabar lapangan & dokumentasi aksi visual.</p>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Right Column: Clean Interactive Form (Matching Modern Standard) -->
            <div class="lg:col-span-7">
                <div class="p-8 sm:p-12 rounded-3xl bg-white border border-gray-200 shadow-xl">
                    
                    <div class="mb-8">
                        <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-1">FORMULIR PESAN</span>
                        <h3 class="text-2xl font-extrabold text-[#365e3e]">Kirimkan Pesan Anda</h3>
                        <p class="text-xs text-gray-500 font-light mt-1">
                            Lengkapi kolom berikut dan tim kami akan segera merespons melalui surel Anda.
                        </p>
                    </div>

                    <form action="{{ route('public.kontak.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   required 
                                   placeholder="Masukkan nama lengkap Anda" 
                                   class="w-full bg-[#fafbfa] border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition shadow-sm">
                        </div>

                        <!-- Email & Organisasi -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Alamat Email -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Alamat Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       required 
                                       placeholder="nama@email.com" 
                                       class="w-full bg-[#fafbfa] border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition shadow-sm">
                            </div>

                            <!-- Organisasi / Instansi (Opsional) -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Instansi / Organisasi <span class="text-gray-400 font-light text-[10px]">(Opsional)</span>
                                </label>
                                <input type="text" 
                                       name="phone" 
                                       placeholder="Nama LSM, Universitas, dll" 
                                       class="w-full bg-[#fafbfa] border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition shadow-sm">
                            </div>
                        </div>

                        <!-- Subjek / Topik -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Subjek / Kepentingan <span class="text-red-500">*</span>
                            </label>
                            <select name="subject" required class="w-full bg-[#fafbfa] border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition shadow-sm">
                                <option value="Inisiasi Kemitraan & Kolaborasi">Inisiasi Kemitraan & Kolaborasi Proyek</option>
                                <option value="Permohonan Data & Kolaborasi Riset">Permohonan Data & Kolaborasi Riset</option>
                                <option value="Keterlibatan Pemuda & Relawan">Keterlibatan Pemuda & Relawan Konservasi</option>
                                <option value="Edukasi Lingkungan & Sekolah Alam">Edukasi Lingkungan & Sekolah Alam</option>
                                <option value="Media & Wawancara Publik">Media & Wawancara Publik</option>
                                <option value="Pertanyaan Umum">Pertanyaan Umum Lainnya</option>
                            </select>
                        </div>

                        <!-- Isi Pesan -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Isi Pesan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="message" 
                                      rows="5" 
                                      required 
                                      placeholder="Sampaikan gagasan, pesan, atau rincian permohonan kemitraan Anda di sini..." 
                                      class="w-full bg-[#fafbfa] border border-gray-200 rounded-xl px-4 py-3.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition shadow-sm"></textarea>
                        </div>

                        <!-- Submit Button (Pill Button with Green #365e3e and Circular Arrow like KEM) -->
                        <div class="pt-2">
                            <button type="submit" class="inline-flex items-center justify-center gap-3 w-full sm:w-auto px-8 py-4 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-xs uppercase tracking-wider transition-all duration-300 shadow-xl group hover:scale-[1.02] active:scale-95">
                                <span>Kirimkan Pesan</span>
                                <span class="w-6 h-6 rounded-full bg-white text-[#365e3e] flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
