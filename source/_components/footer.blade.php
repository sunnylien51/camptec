@php
    $contactInfo = $page->asArray($page->contactInfo ?? []);
    $footerColumns = $page->asArray($page->footerColumns ?? []);
    $navigateColumn = !empty($footerColumns) ? $page->asArray($footerColumns[0]) : [];
    $navigateTitle = $navigateColumn['title'] ?? 'NAVIGATE';
    $navigateLinks = $page->asArray($navigateColumn['links'] ?? []);
    $companyName = $page->companyName ?? $page->siteName;
@endphp
{{-- ----------------------------------------------------------------------
     ★ SECTION · Footer - 頁尾
     ---------------------------------------------------------------------- --}}
<footer class="w-full relative mt-auto bg-bg">
    <div class="layout-grid pt-16 lg:pt-[100px] pb-10 lg:pb-12 gap-y-10 lg:gap-y-12">
        {{-- Logo 1–…／Contact 7–9／Navigate 10–12 --}}
        <div class="col-span-12 lg:col-span-5 flex flex-col items-start">
            <a href="/" class="group" aria-label="{{ $page->siteName }} Home">
                <span class="logo-swap relative inline-flex">
                    <img src="/images/logo.svg" alt="{{ $page->siteName }}" class="h-[76px] lg:h-[102px] w-auto">
                    <img src="/images/logo-colorful.svg" alt="" aria-hidden="true" class="logo-swap-color absolute inset-0 h-full w-full object-contain opacity-0 pointer-events-none transition-opacity duration-300 group-hover:opacity-100">
                </span>
            </a>
        </div>

        <div class="col-span-12 lg:col-start-7 lg:col-span-3 flex flex-col gap-3 items-start">
            <p class="text-b3 text-main2">CONTACT</p>
            <div class="flex flex-col gap-1 text-b2 text-main1">
                @if (!empty($contactInfo['tel']))
                    <a href="tel:{{ $contactInfo['telHref'] ?? preg_replace('/\D+/', '', $contactInfo['tel']) }}" class="hover:text-main3 transition-colors">
                        Tel {{ $contactInfo['tel'] }}
                    </a>
                @endif
                @if (!empty($contactInfo['fax']))
                    <p>Fax {{ $contactInfo['fax'] }}</p>
                @endif
                @if (!empty($contactInfo['email']))
                    <a href="mailto:{{ $contactInfo['email'] }}" class="hover:text-main3 transition-colors">
                        {{ $contactInfo['email'] }}
                    </a>
                @endif
                @if (!empty($contactInfo['address']))
                    <p>{{ $contactInfo['address'] }}</p>
                @endif
            </div>
        </div>

        @if (count($navigateLinks) > 0)
            <div class="col-span-12 lg:col-span-3 flex flex-col gap-3 items-start">
                <p class="text-b3 text-main2">{{ $navigateTitle }}</p>
                <div class="w-full grid grid-cols-2 gap-x-4 gap-y-1 text-b2 text-main1">
                    @foreach ($navigateLinks as $link)
                        @php $link = $page->asArray($link); @endphp
                        <a href="{{ $link['url'] ?? '#' }}" class="hover:text-main3 transition-colors">
                            {{ $link['label'] ?? '' }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="col-span-12 h-px bg-main1/20"></div>

        <div class="col-span-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center text-b3 gap-1 text-main1/60">
                <p>© {{ date('Y') }} {{ $companyName }}</p>
                <div class="flex flex-wrap items-center gap-x-2">
                    <a href="/privacy/" class="hover:text-main3 transition-colors">Privacy Policy </a>
                    |
                    <a href="/terms/" class="hover:text-main3 transition-colors">Terms of Service</a>
                </div>
            </div>

            <button type="button" id="back-to-top" class="group inline-flex items-center gap-3 cursor-pointer text-main1 self-end md:self-auto" aria-label="Back to top">
                <span class="text-b3">BACK TO TOP</span>
                <span class="btn-icon shrink-0" aria-hidden="true">
                    <i data-lucide="arrow-up" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </button>
        </div>
    </div>
</footer>
