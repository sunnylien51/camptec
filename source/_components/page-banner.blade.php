{{-- ----------------------------------------------------------------------
     ★ SECTION · Page banner - 內頁主視覺
     ---------------------------------------------------------------------- --}}
@php
    $title = $title ?? ($zhTitle ?? '');
    $intro = $intro ?? '';
    $image = $image ?? '';
    $imageAlt = $imageAlt ?? $title;
    $crumbs = $crumbs ?? [];
    $showScroll = $showScroll ?? true;
    // paperEdge：false 關閉；true／'bg'／色碼 → 掛在 banner 底（蓋過色遮）
    $paperEdge = $paperEdge ?? false;
    $paperEdgeFill = $paperEdge === true ? 'bg' : $paperEdge;
@endphp
<section id="page-banner" class="page-banner relative z-0 w-full h-[420px] md:h-[500px] lg:h-[600px] bg-main1-deep flex flex-col justify-between pt-8 md:pt-10 pb-10 md:pb-16">
    {{-- 媒體／文案裁切在內層；紙邊要往下疊，不能被 section overflow 裁掉 --}}
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none" aria-hidden="true">
        @if ($image !== '')
            <div class="page-banner-media absolute inset-0 overflow-hidden">
                <img
                    src="{{ $image }}"
                    alt="{{ $imageAlt }}"
                    data-banner-parallax
                    class="absolute left-0 top-[-12%] w-full h-[130%] object-cover object-center will-change-transform"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-main1-deep/90 via-main1-deep/40 to-main1-deep/15"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-main1-deep/80"></div>
            </div>
        @endif
    </div>

    <div class="page-banner-content layout-grid relative z-10 w-full" data-banner-content>
        <nav class="col-span-12 flex items-center gap-2.5 text-b3 uppercase" aria-label="Breadcrumb" data-aos="fade-up" data-aos-offset="0">
            <a href="/" class="text-bg/60 hover:text-bg transition-colors">Home</a>
            @foreach ($crumbs as $crumb)
                @php $crumb = is_array($crumb) ? $crumb : ['name' => $crumb]; @endphp
                <span class="text-bg/40" aria-hidden="true">/</span>
                @if (!empty($crumb['link']))
                    <a href="{{ $crumb['link'] }}" class="text-bg/60 hover:text-bg transition-colors">{{ $crumb['name'] ?? '' }}</a>
                @else
                    <span class="text-bg">{{ $crumb['name'] ?? '' }}</span>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="page-banner-content layout-grid relative z-10 w-full gap-y-5" data-banner-content>
        <h1 class="col-span-12 lg:col-span-10 text-d1 text-bg" data-aos="fade-up" data-aos-delay="50" data-aos-offset="0">
            {{ $title }}
        </h1>

        <div class="col-span-12 flex flex-col md:flex-row md:items-center gap-5 md:gap-10" data-aos="fade-up" data-aos-delay="100" data-aos-offset="0">
            @if ($intro !== '')
                <p class="text-b1 text-bg/85 max-w-[540px] shrink-0">{{ $intro }}</p>
            @endif

            <div class="hidden md:block flex-1 h-px bg-bg/25" aria-hidden="true"></div>

            @if ($showScroll)
                <a href="#content" class="flex items-center gap-2.5 shrink-0 text-b3 text-bg/70 uppercase hover:text-bg transition-colors self-start md:self-auto">
                    <span>Scroll</span>
                    <img src="/images/about-scroll-arrow.svg" alt="" class="w-3 h-4" aria-hidden="true">
                </a>
            @endif
        </div>
    </div>

    @if ($paperEdgeFill)
        <div data-paper-edge data-anchor="bottom" data-fill="{{ $paperEdgeFill }}" data-source="#page-banner"></div>
    @endif
</section>
