@php
    $pageSections = isset($dynamicSectionsByPage) && isset($pageKey)
        ? ($dynamicSectionsByPage[$pageKey] ?? collect())
        : collect();
@endphp

@foreach($pageSections as $sec)
    @php
        $bg = $sec->bg_color ?: '#ffffff';
        $txt = $sec->text_color ?: '#1f2937';
    @endphp

    @if($sec->layout_type === 'banner_cta')
        <section class="relative py-20 sm:py-28 overflow-hidden" style="background-color: {{ $bg }}; color: {{ $txt }};">
            @if($sec->image)
                <div class="absolute inset-0 z-0">
                    <img src="{{ $sec->image }}" alt="{{ $sec->title }}" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-black/55"></div>
                </div>
            @endif
            <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10 text-center space-y-5 {{ $sec->image ? 'text-white' : '' }}">
                @if($sec->badge)
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-extrabold uppercase tracking-widest bg-white/15 border border-white/20" style="{{ $sec->image ? '' : 'color: var(--wana-accent);' }}">{{ $sec->badge }}</span>
                @endif
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">{{ $sec->title }}</h2>
                @if($sec->content)
                    <p class="text-sm sm:text-base font-light leading-relaxed max-w-2xl mx-auto opacity-90 whitespace-pre-line">{{ $sec->content }}</p>
                @endif
                @if($sec->button_text && $sec->button_url)
                    <div class="pt-3">
                        <a href="{{ $sec->button_url }}" class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full text-white font-bold text-xs uppercase tracking-wider shadow-lg transition hover:scale-105" style="background-color: var(--wana-primary);">
                            <span>{{ $sec->button_text }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>

    @elseif($sec->layout_type === 'quote')
        <section class="py-16 sm:py-24 border-b border-gray-100" style="background-color: {{ $bg }}; color: {{ $txt }};">
            <div class="max-w-4xl mx-auto px-6 text-center space-y-4">
                @if($sec->badge)
                    <span class="text-xs font-bold uppercase tracking-[0.25em] block" style="color: var(--wana-accent);">{{ $sec->badge }}</span>
                @endif
                <blockquote class="text-2xl sm:text-3xl md:text-4xl font-serif italic leading-relaxed" style="color: var(--wana-heading);">
                    &ldquo;{{ $sec->title }}&rdquo;
                </blockquote>
                @if($sec->content)
                    <p class="text-sm sm:text-base font-light leading-relaxed max-w-2xl mx-auto opacity-85 whitespace-pre-line">{{ $sec->content }}</p>
                @endif
            </div>
        </section>

    @elseif($sec->layout_type === 'image_showcase')
        <section class="py-16 sm:py-24 border-b border-gray-100" style="background-color: {{ $bg }}; color: {{ $txt }};">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="text-center max-w-3xl mx-auto space-y-2">
                    @if($sec->badge)
                        <span class="text-xs font-bold uppercase tracking-widest block" style="color: var(--wana-accent);">{{ $sec->badge }}</span>
                    @endif
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight" style="color: var(--wana-heading);">{{ $sec->title }}</h2>
                    @if($sec->content)
                        <p class="text-sm sm:text-base font-light leading-relaxed opacity-85 whitespace-pre-line">{{ $sec->content }}</p>
                    @endif
                </div>
                @if($sec->image)
                    <div class="rounded-3xl overflow-hidden shadow-xl border border-gray-100">
                        <img src="{{ $sec->image }}" alt="{{ $sec->title }}" class="w-full max-h-[540px] object-cover">
                    </div>
                @endif
                @if($sec->button_text && $sec->button_url)
                    <div class="text-center">
                        <a href="{{ $sec->button_url }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-xs font-bold uppercase tracking-wider shadow-md" style="background-color: var(--wana-primary);">
                            <span>{{ $sec->button_text }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

    @elseif($sec->layout_type === 'rich_text')
        <section class="py-16 sm:py-24 border-b border-gray-100" style="background-color: {{ $bg }}; color: {{ $txt }};">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
                @if($sec->badge)
                    <span class="text-xs font-bold uppercase tracking-widest block" style="color: var(--wana-accent);">{{ $sec->badge }}</span>
                @endif
                <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight" style="color: var(--wana-heading);">{{ $sec->title }}</h2>
                @if($sec->content)
                    <div class="text-sm sm:text-base font-light leading-relaxed space-y-4 whitespace-pre-line opacity-90">{{ $sec->content }}</div>
                @endif
                @if($sec->button_text && $sec->button_url)
                    <div class="pt-2">
                        <a href="{{ $sec->button_url }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-white text-xs font-bold uppercase tracking-wider shadow-md" style="background-color: var(--wana-primary);">
                            <span>{{ $sec->button_text }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>

    @else
        {{-- text_image_right or text_image_left --}}
        <section class="py-16 sm:py-24 border-b border-gray-100" style="background-color: {{ $bg }}; color: {{ $txt }};">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    <div class="lg:col-span-6 space-y-4 {{ $sec->layout_type === 'text_image_left' ? 'lg:order-2' : '' }}">
                        @if($sec->badge)
                            <span class="text-xs font-bold uppercase tracking-widest block" style="color: var(--wana-accent);">{{ $sec->badge }}</span>
                        @endif
                        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight" style="color: var(--wana-heading);">{{ $sec->title }}</h2>
                        @if($sec->content)
                            <p class="text-sm sm:text-base font-light leading-relaxed opacity-90 whitespace-pre-line">{{ $sec->content }}</p>
                        @endif
                        @if($sec->button_text && $sec->button_url)
                            <div class="pt-2">
                                <a href="{{ $sec->button_url }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full text-white font-bold text-xs uppercase tracking-wider shadow-md transition hover:scale-105" style="background-color: var(--wana-primary);">
                                    <span>{{ $sec->button_text }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($sec->image)
                        <div class="lg:col-span-6 {{ $sec->layout_type === 'text_image_left' ? 'lg:order-1' : '' }}">
                            <div class="rounded-3xl overflow-hidden shadow-xl border border-gray-100">
                                <img src="{{ $sec->image }}" alt="{{ $sec->title }}" class="w-full h-[320px] sm:h-[420px] object-cover">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endforeach
