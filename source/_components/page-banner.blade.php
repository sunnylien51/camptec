{{-- ----------------------------------------------------------------------
     ★ SECTION · Page banner - 內頁主視覺
     type：image（深底圖，預設）／text（淺底文案，Figma Type=Text）
     paperEdge：image 預設 bg（Banner 底紙邊）；text 預設關。傳 false 可關，或傳 fill token／色碼覆寫
     ---------------------------------------------------------------------- --}}
@php
    $type = $type ?? 'image';
    $title = $title ?? ($zhTitle ?? '');
    $intro = $intro ?? '';
    $image = $image ?? '';
    $imageAlt = $imageAlt ?? $title;
    $crumbs = $crumbs ?? [];
    $showScroll = $showScroll ?? ($type !== 'text');
    $paperEdge = $paperEdge ?? ($type === 'text' ? false : 'bg');
    $paperEdgeFill = $paperEdge === true ? 'bg' : $paperEdge;
    $showContactInfo = $showContactInfo ?? false;
    $contactInfo = $page->asArray($page->contactInfo ?? []);
@endphp

@if ($type === 'text')
<section id="page-banner" class="page-banner page-banner--text relative z-0 w-full min-h-[300px] md:min-h-[340px] lg:min-h-[380px] bg-bg border-y border-main1/12 flex flex-col justify-between pt-8 md:pt-10 pb-10 md:pb-14 overflow-hidden">
    <img
        src="/images/banner-dot-field.svg"
        alt=""
        class="pointer-events-none absolute right-6 md:right-10 top-8 md:top-9 w-[160px] md:w-[200px] lg:w-[246px] h-auto opacity-70"
        aria-hidden="true"
    >

    <div class="page-banner-content layout-grid relative z-10 w-full" data-banner-content>
        <nav class="col-span-12 flex items-center gap-2.5 text-b3 uppercase" aria-label="Breadcrumb" data-aos="fade-up" data-aos-offset="0">
            <a href="/" class="text-main1/50 hover:text-main1 transition-colors">Home</a>
            @foreach ($crumbs as $crumb)
                @php $crumb = is_array($crumb) ? $crumb : ['name' => $crumb]; @endphp
                <span class="text-main1/30" aria-hidden="true">/</span>
                @if (!empty($crumb['link']))
                    <a href="{{ $crumb['link'] }}" class="text-main1/50 hover:text-main1 transition-colors">{{ $crumb['name'] ?? '' }}</a>
                @else
                    <span class="text-main1">{{ $crumb['name'] ?? '' }}</span>
                @endif
            @endforeach
        </nav>
    </div>

    @php
        $showTextAside = $intro !== '' || $showContactInfo || $showScroll;
    @endphp

    <div class="page-banner-content layout-grid relative z-10 w-full items-end gap-y-8" data-banner-content>
        <h1 class="col-span-12 {{ $showTextAside ? 'lg:col-span-6' : '' }} text-d1 text-main1" data-aos="fade-up" data-aos-delay="50" data-aos-offset="0">
            {{ $title }}
        </h1>

        @if ($showTextAside)
            <div class="col-span-12 lg:col-span-6 flex flex-col gap-4 items-start pb-1 md:pb-3.5" data-aos="fade-up" data-aos-delay="100" data-aos-offset="0">
                <span class="w-8 h-0.5 bg-main3 shrink-0" aria-hidden="true"></span>

                @if ($intro !== '')
                    <p class="text-b1 text-gray5 max-w-[380px]">{{ $intro }}</p>
                @endif

                @if ($showContactInfo)
                    <div class="w-full flex flex-col gap-[18px] items-start pt-1">
                        <div class="flex flex-wrap gap-x-12 gap-y-4 items-start">
                            @if (!empty($contactInfo['tel']))
                                <div class="flex flex-col gap-1 items-start">
                                    <span class="text-b3 text-main3">TEL</span>
                                    <a href="tel:{{ $contactInfo['telHref'] ?? preg_replace('/\D+/', '', $contactInfo['tel']) }}" class="text-b2 text-main1 hover:text-main3 transition-colors">
                                        {{ $contactInfo['tel'] }}
                                    </a>
                                </div>
                            @endif
                            @if (!empty($contactInfo['email']))
                                <div class="flex flex-col gap-1 items-start min-w-0">
                                    <span class="text-b3 text-main3">EMAIL</span>
                                    <a href="mailto:{{ $contactInfo['email'] }}" class="text-b2 text-main1 hover:text-main3 transition-colors break-all">
                                        {{ $contactInfo['email'] }}
                                    </a>
                                </div>
                            @endif
                        </div>
                        @if (!empty($contactInfo['address']))
                            <div class="flex flex-col gap-1 items-start">
                                <span class="text-b3 text-main3">ADDRESS</span>
                                <p class="text-b2 text-main1">{{ $contactInfo['address'] }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($showScroll)
                    <a href="#content" class="flex items-center gap-2.5 shrink-0 text-b3 text-main1/60 uppercase hover:text-main1 transition-colors">
                        <span>Scroll</span>
                        <img src="/images/about-scroll-arrow.svg" alt="" class="w-3 h-4 opacity-60" aria-hidden="true">
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
@else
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
@endif
