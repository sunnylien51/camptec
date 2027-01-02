{{-- ----------------------------------------------------------------------
     ★ SECTION · Page CTA - 內頁開始專案與章節連結
     用法：@include('_components.page-cta', ['exclude' => 'about'])
     exclude：當頁 key（about／rd／strengths／services／facilities），該列不輸出
     各列簡介取自該頁 banner.intro（與 Banner 共用，不另存 desc）
     ---------------------------------------------------------------------- --}}
@php
    $pageCta = $page->asArray($page->pageCta ?? []);
    $exclude = $exclude ?? '';
    $eyebrow = $eyebrow ?? 'START A PROJECT';
    $title = $title ?? ($pageCta['title'] ?? '');
    $body = $body ?? ($pageCta['body'] ?? '');
    $zClass = $zClass ?? 'z-[3]';

    $introByKey = [
        'about' => $page->asArray(($page->asArray($page->aboutPage ?? []))['banner'] ?? [])['intro'] ?? '',
        'rd' => $page->asArray(($page->asArray($page->rdPage ?? []))['banner'] ?? [])['intro'] ?? '',
        'strengths' => $page->asArray(($page->asArray($page->strengthsPage ?? []))['banner'] ?? [])['intro'] ?? '',
        'services' => $page->asArray(($page->asArray($page->servicesPage ?? []))['banner'] ?? [])['intro'] ?? '',
        'facilities' => $page->asArray(($page->asArray($page->facilitiesPage ?? []))['banner'] ?? [])['intro'] ?? '',
    ];

    $allLinks = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($pageCta['links'] ?? [])
    );
    $links = [];
    foreach ($allLinks as $i => $link) {
        if (($link['key'] ?? '') === $exclude) {
            continue;
        }
        $key = $link['key'] ?? '';
        $link['_ord'] = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
        $link['_desc'] = $introByKey[$key] ?? ($link['desc'] ?? '');
        $links[] = $link;
    }
@endphp
<section class="relative {{ $zClass }} w-full bg-[#E6E4DF] pt-16 md:pt-20 lg:pt-[100px] pb-20 md:pb-24 lg:pb-[120px]">
    <div data-paper-edge data-fill="#E6E4DF"></div>

    <div class="layout-grid gap-y-12 md:gap-y-14 lg:gap-y-16">
        <div class="col-span-12 flex flex-col gap-10 md:gap-12 lg:gap-16">
            <div class="section-head section-head--narrow">
                <div class="section-eyebrow" data-aos="fade-up">
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>{{ $eyebrow }}</span>
                </div>
                <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                    {{ $title }}
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                <div class="hidden lg:block" aria-hidden="true"></div>
                <div class="flex flex-col gap-6 md:gap-8 items-start">
                    <p class="text-b1 text-gray5">{{ $body }}</p>
                    <a href="/contact/" class="btn-primary">
                        <span>Request a Consultation</span>
                        <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>

        @if (count($links) > 0)
            <div class="col-span-12 flex flex-col" data-aos="fade-up" data-aos-delay="150">
                @foreach ($links as $link)
                    <a
                        href="{{ $link['url'] ?? '#' }}"
                        class="group page-cta-link border-t border-main1/15 last:border-b flex flex-col md:flex-row md:items-center gap-4 md:gap-8 lg:gap-10 py-6 md:py-7 px-0 hover:px-6 lg:hover:px-10 transition-[padding,background-color] duration-300 hover:bg-main1/5"
                    >
                        <div class="flex items-center gap-3 md:contents min-w-0">
                            <span class="text-b3 text-main2 shrink-0 w-auto md:w-[70px]">{{ $link['_ord'] ?? '' }}</span>
                            <span class="text-h2 text-main1 shrink-0 md:w-[200px] lg:flex-1 min-w-0">{{ $link['title'] ?? '' }}</span>
                        </div>
                        <span class="text-b3 text-gray5 uppercase md:flex-1 min-w-0">{{ $link['_desc'] ?? '' }}</span>
                        <span class="btn-icon shrink-0 self-end md:self-auto pointer-events-none" aria-hidden="true">
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
