@php
    $contactInfo = $page->asArray($page->contactInfo ?? []);
    $footerColumns = $page->asArray($page->footerColumns ?? []);
    $navigateColumn = !empty($footerColumns) ? $page->asArray($footerColumns[0]) : [];
    $navigateTitle = $navigateColumn['title'] ?? 'NAVIGATE';
    $navigateLinks = $page->asArray($navigateColumn['links'] ?? []);
    $companyName = $page->companyName ?? $page->siteName;
@endphp
<footer class="w-full relative mt-auto bg-bg">
    <div class="layout-grid pt-16 lg:pt-[100px] pb-10 lg:pb-12 flex flex-col gap-10 lg:gap-12">
        {{-- Top Row: Logo + Contact & Navigate --}}
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-x-20 items-start">
            <div class="lg:col-span-5 flex flex-col items-start">
                <a href="/" aria-label="{{ $page->siteName }} Home">
                    <img src="/images/logo.svg" alt="{{ $page->siteName }}" class="h-[76px] lg:h-[102px] w-auto">
                </a>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-12 items-start">
                {{-- Contact --}}
                <div class="flex flex-col gap-3 items-start">
                    <p class="text-b3 text-main3">CONTACT</p>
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

                {{-- Navigate --}}
                @if (count($navigateLinks) > 0)
                    <div class="flex flex-col gap-3 items-start">
                        <p class="text-b3 text-main3">{{ $navigateTitle }}</p>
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
            </div>
        </div>

        {{-- Divider --}}
        <div class="w-full h-px bg-main1/20"></div>

        {{-- Bottom Row: Legal & Back to Top --}}
        <div class="w-full flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <p class="text-b3 text-main1/60">
                © {{ date('Y') }} {{ $companyName }} All Rights Reserved.
            </p>

            <button type="button" id="back-to-top" class="group inline-flex items-center gap-3 cursor-pointer text-main1 hover:text-main3 transition-colors" aria-label="Back to top">
                <span class="text-b3">BACK TO TOP</span>
                <span class="w-12 h-12 border border-main1/40 group-hover:border-main3 group-hover:bg-main1 group-hover:text-bg flex items-center justify-center transition-colors duration-300">
                    <i data-lucide="arrow-up" class="w-5 h-5" aria-hidden="true"></i>
                </span>
            </button>
        </div>
    </div>
</footer>
