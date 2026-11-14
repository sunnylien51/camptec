@php
    $contactInfo = $page->asArray($page->contactInfo ?? []);
    $socialLinks = $page->asArray($page->socialLinks ?? []);
    $footerColumns = $page->asArray($page->footerColumns ?? []);
    $socialIcons = [
        'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
        'youtube' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
    ];
@endphp
<footer class="w-full relative mt-auto">
    <div class="w-full bg-white rounded-t-[40px] lg:rounded-t-[72px] shadow-[0px_-16px_48px_0px_rgba(37,35,34,0.06)]">
        <div class="layout-grid pt-16 lg:pt-20 pb-10 flex flex-col gap-12 lg:gap-16">
            <div class="w-full flex flex-col lg:flex-row justify-between items-start gap-8">
                <div class="flex flex-col gap-3">
                    <span class="font-serif text-ch4 text-main1">{{ $page->siteName }}</span>
                    <p class="text-cb2 text-gray4 max-w-md">{{ $page->siteDescription }}</p>
                </div>

                @php
                    $visibleSocial = [];
                    foreach ($socialLinks as $social) {
                        $social = $page->asArray($social);
                        $url = $social['url'] ?? '';
                        if ($url !== '' && $url !== '#') {
                            $visibleSocial[] = $social;
                        }
                    }
                @endphp
                @if (count($visibleSocial) > 0)
                    <div class="flex items-center gap-4">
                        @foreach ($visibleSocial as $social)
                            @php
                                $icon = $social['icon'] ?? '';
                                $svg = $socialIcons[$icon] ?? null;
                            @endphp
                            @if ($svg)
                                <a href="{{ $social['url'] }}" class="btn-icon" aria-label="{{ $social['label'] ?? $icon }}" target="_blank" rel="noopener noreferrer">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $svg !!}</svg>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="w-full flex flex-col lg:flex-row justify-between items-start gap-12 lg:gap-16">
                <div class="w-full lg:w-auto grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5 lg:min-w-[420px]">
                    @if (!empty($contactInfo['tel']))
                        <div class="flex flex-col items-start gap-1">
                            <span class="text-gray3 text-cb3 uppercase">電話</span>
                            <a href="tel:{{ $contactInfo['telHref'] ?? preg_replace('/\D+/', '', $contactInfo['tel']) }}" class="text-main1 text-cb2 hover:text-main2 transition-colors">{{ $contactInfo['tel'] }}</a>
                        </div>
                    @endif
                    @if (!empty($contactInfo['email']))
                        <div class="flex flex-col items-start gap-1">
                            <span class="text-gray3 text-cb3 uppercase">信箱</span>
                            <a href="mailto:{{ $contactInfo['email'] }}" class="text-main1 text-cb2 hover:text-main2 transition-colors">{{ $contactInfo['email'] }}</a>
                        </div>
                    @endif
                    @if (!empty($contactInfo['address']))
                        <div class="flex flex-col items-start gap-1 md:col-span-2">
                            <span class="text-gray3 text-cb3 uppercase">地址</span>
                            <span class="text-main1 text-cb2">{{ $contactInfo['address'] }}</span>
                        </div>
                    @endif
                </div>

                <div class="hidden lg:block w-px self-stretch bg-gray1"></div>

                <div class="flex-1 w-full max-w-[640px] grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 items-start">
                    @foreach ($footerColumns as $column)
                        @php
                            $column = $page->asArray($column);
                            $links = $page->asArray($column['links'] ?? []);
                            $title = $column['title'] ?? '';
                        @endphp
                        <div class="flex flex-col items-start {{ $title ? 'gap-1' : 'gap-3' }}">
                            @if ($title)
                                <span class="text-main1 text-cb2 mb-1">{{ $title }}</span>
                                @foreach ($links as $link)
                                    @php $link = $page->asArray($link); @endphp
                                    <a href="{{ $link['url'] ?? '#' }}" class="text-gray4 text-cb2 hover:text-main2 transition-colors">{{ $link['label'] ?? '' }}</a>
                                @endforeach
                            @else
                                @foreach ($links as $link)
                                    @php $link = $page->asArray($link); @endphp
                                    <a href="{{ $link['url'] ?? '#' }}" class="text-main1 text-cb2 hover:text-main2 transition-colors">{{ $link['label'] ?? '' }}</a>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="w-full pt-4 text-gray3 text-cb3">
                <div>© {{ date('Y') }} {{ $page->siteName }}. Designed by <a href="https://ppnet.tw/" target="_blank" rel="noopener noreferrer" class="hover:text-main1 transition-colors underline">PPNET</a></div>
            </div>
        </div>
    </div>

    <button id="back-to-top" class="btn-icon-solid fixed right-4 bottom-4 lg:right-6 lg:bottom-6 z-50 w-12 h-12 lg:w-14 lg:h-14 shadow-lg transition-all duration-300 hover:scale-110 active:scale-95 opacity-0 pointer-events-none" aria-label="返回頁首">
        <i data-lucide="chevron-up" class="w-5 h-5"></i>
    </button>
</footer>
