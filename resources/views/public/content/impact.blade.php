<section id="dampak" class="py-24 bg-forest relative overflow-hidden">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-3xl h-96 bg-orange_wana/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center mb-20 max-w-3xl mx-auto">
            <div class="inline-flex items-center space-x-3 mb-4">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                    {{ app()->getLocale() === 'en' ? 'Our Impact' : 'Dampak Nyata' }}
                </span>
                <span class="h-[1px] w-8 bg-orange_wana"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-bold text-white leading-tight mb-6">
                {{ app()->getLocale() === 'en' ? 'Impact in Numbers' : 'Dampak dalam Angka' }}
            </h2>
            <p class="text-lg text-gray-300 font-light leading-relaxed">
                {{ app()->getLocale() === 'en' ? 'Over our journey, we did not just stay busy. We moved to create a real impact for nature and humans.' : 'Selama perjalanan, kami tidak sekadar sibuk. Kami bergerak untuk menciptakan dampak nyata bagi alam dan manusia.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @foreach($impacts as $item)
                <div class="group bg-white/5 backdrop-blur-sm border border-white/10 p-10 rounded-sm hover:bg-white/10 hover:border-orange_wana/50 hover:-translate-y-2 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute left-0 top-0 w-1 h-full bg-orange_wana scale-y-0 group-hover:scale-y-100 origin-bottom transition-transform duration-500"></div>

                    <div class="text-orange_wana mb-6 opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-all duration-300 transform origin-left">
                        @if($item->icon === 'money')
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @elseif($item->icon === 'briefcase')
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.896 1.972-1.972 1.972H5.722c-1.094 0-1.972-.878-1.972-1.972v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                        @elseif($item->icon === 'users')
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-3.833-6.24H17.5m-15 0h2.125a4.125 4.125 0 002.307-7.568 4.124 4.124 0 016.942 2.307c0 1.285-.58 2.434-1.493 3.197m-5.022 5.022h5.022m0 0a5.53 5.53 0 01-5.022-5.022m5.022 5.022a5.53 5.53 0 00-5.022-5.022" />
                            </svg>
                        @elseif($item->icon === 'globe')
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918" />
                            </svg>
                        @elseif($item->icon === 'tree')
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 12h7.5M12 12v.25c0 1.243-.495 2.435-1.376 3.315-1.04.935-2.227 1.815-3.374 2.685M12 12V4.5m0 0a3.75 3.75 0 0 1 3.75 3.75V12m-3.75-7.5a3.75 3.75 0 0 0-3.75 3.75V12" />
                            </svg>
                        @else
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" />
                            </svg>
                        @endif
                    </div>
                    
                    <div class="flex items-baseline space-x-1 mb-2">
                        <h3 class="text-5xl font-black text-white tracking-tighter">{{ $item->value }}</h3>
                    </div>
                    
                    <p class="text-gray-400 font-light text-sm tracking-wide uppercase mt-4">{{ $item->label }}</p>
                    
                    @if($item->sublabel)
                        <p class="text-xs text-gray-500 mt-2 font-light">{{ $item->sublabel }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
