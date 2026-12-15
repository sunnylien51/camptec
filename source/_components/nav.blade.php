@php
    $navItems = $page->asArray($page->navItems ?? []);
    $navCta = $page->asArray($page->navCta ?? []);
@endphp
<header id="main-header" class="w-full relative z-[100] bg-bg">
    <nav class="layout-grid-bar h-[76px] lg:h-[92px] justify-between items-center transition-all duration-300 relative" id="main-nav">
        {{-- Mobile Logo (left) / Desktop Logo (centered) --}}
        <a href="/" class="flex items-center z-50 lg:absolute lg:left-1/2 lg:top-1/2 lg:-translate-x-1/2 lg:-translate-y-1/2" aria-label="{{ $page->siteName }} Home">
            <img id="main-logo" src="/images/logo.svg" alt="{{ $page->siteName }}" class="h-[44px] lg:h-[60px] w-auto transition-all duration-300">
        </a>

        <button id="mobile-menu-btn" class="lg:hidden text-main1 p-2 focus:outline-none z-50 flex items-center justify-center cursor-pointer" aria-label="Open menu" aria-expanded="false" aria-controls="nav-menu">
            <i data-lucide="menu" id="mobile-menu-icon" class="w-6 h-6"></i>
        </button>

        {{-- 手機：左緣弧形 clip 展開（形狀變形，非位移弧線）；桌機：一般橫列 --}}
        <div
            id="nav-menu"
            class="fixed lg:static top-0 right-0 max-w-full w-full md:w-[320px] lg:w-full h-screen max-h-[100dvh] lg:h-auto z-40 overflow-visible pointer-events-none lg:pointer-events-auto invisible lg:visible"
            data-open="false"
            aria-hidden="true"
        >
            <div id="nav-menu-slide" class="nav-menu-slide w-full h-full lg:h-auto bg-bg lg:bg-transparent shadow-2xl lg:shadow-none will-change-[clip-path]">
                <div id="nav-menu-inner" class="w-full h-full lg:h-auto p-6 md:px-12 pt-24 pb-12 lg:p-0 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 lg:gap-10 overflow-y-auto lg:overflow-visible">
                    <ul class="flex flex-col lg:flex-row lg:items-center gap-2 lg:gap-7 w-full lg:w-auto">
                        @foreach ($navItems as $item)
                            @php
                                $item = $page->asArray($item);
                                $children = $page->asArray($item['children'] ?? []);
                                $url = $item['url'] ?? '#';
                                $label = $item['label'] ?? '';
                            @endphp
                            @if (count($children) > 0)
                                <li class="relative group py-1 lg:py-0 mobile-dropdown">
                                    <a href="{{ $url }}" class="nav-link justify-between lg:justify-start mobile-dropdown-toggle {{ $page->isActive($url) }}">
                                        <span>{{ $label }}</span>
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray3 group-hover:text-main2 transition-transform duration-200 group-hover:rotate-180 icon-arrow"></i>
                                    </a>
                                    <div class="dropdown-menu-wrapper">
                                        <div class="dropdown-menu-inner">
                                            <div class="w-full lg:w-48 bg-gray1/60 lg:bg-white rounded-[10px] lg:shadow-lg flex flex-col overflow-hidden">
                                                @foreach ($children as $child)
                                                    @php $child = $page->asArray($child); @endphp
                                                    <a href="{{ $child['url'] ?? '#' }}" class="dropdown-item">
                                                        <span>{{ $child['label'] ?? '' }}</span>
                                                        <i data-lucide="chevron-right" class="w-4 h-4 dropdown-item-arrow"></i>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @else
                                <li class="py-1 lg:py-0">
                                    <a href="{{ $url }}" class="nav-link whitespace-nowrap {{ $page->isActive($url) }}">{{ $label }}</a>
                                </li>
                            @endif
                        @endforeach
                    </ul>

                    @if (!empty($navCta['label']) && !empty($navCta['url']))
                        <a href="{{ $navCta['url'] }}" class="btn-outline w-full lg:w-auto shrink-0">
                            <span>{{ $navCta['label'] }}</span>
                            <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/40 opacity-0 pointer-events-none z-30 lg:hidden" aria-hidden="true"></div>
    </nav>
</header>
