{{-- ----------------------------------------------------------------------
     ★ SECTION · Page CTA - 內頁開始專案與章節連結
     用法：@include('_components.page-cta', ['exclude' => 'about'])
     exclude：當頁 key（about／rd／strengths／services／facilities），該列不輸出
     ---------------------------------------------------------------------- --}}
@php
    $pageCta = $page->asArray($page->pageCta ?? []);
    $exclude = $exclude ?? '';
    $eyebrow = $eyebrow ?? ($pageCta['eyebrow'] ?? 'START A PROJECT');
    $title = $title ?? ($pageCta['title'] ?? '');
    $body = $body ?? ($pageCta['body'] ?? '');
    $buttonLabel = $buttonLabel ?? ($pageCta['buttonLabel'] ?? 'Request a Consultation');
    $buttonUrl = $buttonUrl ?? ($pageCta['buttonUrl'] ?? '/#contact');
    $zClass = $zClass ?? 'z-[3]';
    $links = array_values(array_filter(
        array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($pageCta['links'] ?? [])
        ),
        fn ($link) => ($link['key'] ?? '') !== $exclude
    ));
@endphp
<section class="relative {{ $zClass }} w-full bg-[#E6E4DF] pt-16 md:pt-20 lg:pt-[100px] pb-20 md:pb-24 lg:pb-[120px]">
    <div data-paper-edge data-fill="#E6E4DF"></div>

    <div class="layout-grid gap-y-12 md:gap-y-14 lg:gap-y-16">
        <div class="col-span-12 flex flex-col gap-10 md:gap-12 lg:gap-16">
            <div class="flex flex-col gap-8 md:gap-10 items-start max-w-[950px]">
                <div class="flex items-center gap-2" data-aos="fade-up">
                    <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                    <span class="text-b3 text-main2">{{ $eyebrow }}</span>
                </div>
                <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                    {{ $title }}
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                <div class="hidden lg:block" aria-hidden="true"></div>
                <div class="flex flex-col gap-6 md:gap-8 items-start">
                    <p class="text-b1 text-gray5">{{ $body }}</p>
                    <a href="{{ $buttonUrl }}" class="btn-primary">
                        <span>{{ $buttonLabel }}</span>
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
                        class="group page-cta-link border-t border-main1/15 last:border-b flex flex-col md:flex-row md:items-center gap-4 md:gap-8 lg:gap-10 py-6 md:py-7 px-0 md:px-6 lg:px-10 transition-colors duration-300 hover:bg-main1/5"
                    >
                        <span class="text-b3 text-main2 shrink-0 w-auto md:w-[70px]">{{ $link['num'] ?? '' }}</span>
                        <span class="text-h2 text-main1 shrink-0 md:w-[200px] lg:flex-1 min-w-0">{{ $link['title'] ?? '' }}</span>
                        <span class="text-b3 text-gray5 uppercase md:flex-1 min-w-0">{{ $link['desc'] ?? '' }}</span>
                        <span class="btn-icon shrink-0 self-end md:self-auto pointer-events-none" aria-hidden="true">
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
