@extends('admin.layout')

@section('page_title', '4. Analisis — Pesan Masuk Formulir Kontak')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-extrabold text-[#d97d25] uppercase tracking-widest block">MENU 4 — ANALISIS & INBOX</span>
            <h2 class="text-xl font-black text-[#365e3e] mt-0.5">Pesan Masuk dari Pengunjung Website</h2>
            <p class="text-xs text-gray-500 font-light mt-1">Semua pesan dari halaman Hubungi Kami tercatat di sini untuk tindak lanjut kemitraan & kolaborasi.</p>
        </div>
        <a href="{{ route('admin.analytics.index') }}" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-xs font-bold text-gray-700 transition">
            ← Kembali ke Analisis Kunjungan
        </a>
    </div>

    <div class="space-y-4">
        @forelse($messages as $msg)
            <div class="bg-white rounded-3xl border {{ $msg->is_read ? 'border-gray-200' : 'border-[#d97d25] ring-1 ring-[#d97d25]/20' }} p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            @if(!$msg->is_read)
                                <span class="px-2 py-0.5 rounded-full bg-[#d97d25] text-white text-[10px] font-extrabold uppercase">Baru</span>
                            @endif
                            <span class="px-2.5 py-0.5 rounded-full bg-[#365e3e]/10 text-[#365e3e] text-[10px] font-bold">{{ $msg->subject }}</span>
                            <span class="text-[11px] text-gray-400">{{ $msg->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <h3 class="text-sm font-extrabold text-[#365e3e]">{{ $msg->name }} <span class="font-normal text-gray-500">({{ $msg->email }})</span></h3>
                        @if($msg->phone)
                            <p class="text-xs text-gray-500">Instansi/Kontak: <strong>{{ $msg->phone }}</strong></p>
                        @endif
                        <p class="text-xs sm:text-sm text-gray-700 font-light leading-relaxed pt-2 whitespace-pre-line">{{ $msg->message }}</p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="mailto:{{ $msg->email }}?subject=Re: {{ urlencode($msg->subject) }}" class="px-3 py-1.5 rounded-xl bg-[#365e3e] text-white text-xs font-bold hover:bg-[#28462e] transition">Balas Email</a>
                        <a href="{{ route('admin.messages.read', $msg->id) }}" class="px-3 py-1.5 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold hover:bg-gray-200 transition">{{ $msg->is_read ? 'Tandai Belum Dibaca' : 'Tandai Dibaca' }}</a>
                        <a href="{{ route('admin.messages.delete', $msg->id) }}" onclick="return confirm('Hapus pesan ini?')" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-bold hover:bg-rose-100 transition">Hapus</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-dashed border-gray-300 p-12 text-center text-gray-400 text-sm">
                Belum ada pesan masuk dari formulir kontak.
            </div>
        @endforelse
    </div>

</div>
@endsection
