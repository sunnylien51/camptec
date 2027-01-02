{{-- ----------------------------------------------------------------------
     ★ SECTION · Contact - 專案諮詢表單
     用法：@include('_components.contact-section')
     可覆寫：eyebrowNum／eyebrow／formAction／sectionId
     ---------------------------------------------------------------------- --}}
@php
    $contactInfo = $page->asArray($page->contactInfo ?? []);
    $contactSection = $page->asArray($page->contactSection ?? []);
    $contactPlaceholders = $page->asArray($contactSection['placeholders'] ?? []);
    $contactEmail = $contactInfo['email'] ?? '';
    $contactTel = $contactInfo['tel'] ?? '';
    $contactTelHref = $contactInfo['telHref'] ?? preg_replace('/\D+/', '', $contactTel);
    $eyebrowNum = $eyebrowNum ?? '06';
    $eyebrow = $eyebrow ?? 'START A PROJECT';
    $sectionId = $sectionId ?? 'contact';
    $formAction = $formAction ?? '/contact/';
@endphp
<section id="{{ $sectionId }}" class="relative w-full overflow-hidden">
    <img
        src="{{ $contactSection['image'] ?? '/images/bg-contact.webp' }}"
        alt=""
        class="absolute inset-0 w-full h-full object-cover"
        aria-hidden="true"
        loading="lazy"
    >
    <div class="absolute inset-0 bg-gradient-to-r from-main1-deep/90 to-transparent" aria-hidden="true"></div>

    <div class="layout-grid relative py-20 lg:py-[120px] gap-y-12 lg:gap-y-14 items-end">
        {{-- 文案 1–5／第 6 欄空／表單 7–12 --}}
        <div class="col-span-12 lg:col-span-5 flex flex-col gap-10 items-start justify-end" data-aos="fade-up">
            <div class="section-head w-full">
                <div class="section-eyebrow">
                    @if ($eyebrowNum !== '')
                        <span>{{ $eyebrowNum }}</span>
                    @endif
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>{{ $eyebrow }}</span>
                </div>
                <h2 class="text-h2 text-bg">
                    {!! nl2br(e($contactSection['title'] ?? '')) !!}
                </h2>
            </div>

            <p class="text-b1 text-bg/80 max-w-[510px]">
                {{ $contactSection['body'] ?? '' }}
            </p>

            <div class="flex flex-wrap gap-x-10 gap-y-6 items-start pt-4">
                @if ($contactEmail !== '')
                    <div class="flex flex-col gap-2 items-start min-w-0">
                        <span class="text-b3 text-bg/55">EMAIL</span>
                        <a href="mailto:{{ $contactEmail }}" class="text-b2 text-bg hover:text-main3 transition-colors break-all">
                            {{ $contactEmail }}
                        </a>
                    </div>
                @endif
                @if ($contactTel !== '')
                    <div class="flex flex-col gap-2 items-start min-w-0">
                        <span class="text-b3 text-bg/55">TEL</span>
                        <a href="tel:{{ $contactTelHref }}" class="text-b2 text-bg hover:text-main3 transition-colors">
                            {{ $contactTel }}
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-span-12 lg:col-start-7 lg:col-span-6 self-start" data-aos="fade-up" data-aos-delay="100">
            <div class="w-full bg-bg/80 backdrop-blur-[22px] p-8 lg:p-12 flex flex-col gap-8 items-start">
                <h3 class="text-h3 text-main1">Send an inquiry</h3>

                <form
                    name="contact"
                    method="POST"
                    action="{{ $formAction }}"
                    data-netlify="true"
                    netlify-honeypot="bot-field"
                    class="w-full flex flex-col gap-9 items-start"
                >
                    <input type="hidden" name="form-name" value="contact">
                    <p class="hidden" aria-hidden="true">
                        <label>
                            Don’t fill this out:
                            <input type="text" name="bot-field" tabindex="-1" autocomplete="off">
                        </label>
                    </p>

                    <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-9">
                        <label class="flex flex-col gap-2.5 items-start min-w-0">
                            <span class="text-b3 text-main1">FIRST NAME *</span>
                            <input
                                type="text"
                                name="first-name"
                                required
                                autocomplete="given-name"
                                placeholder="{{ $contactPlaceholders['firstName'] ?? '' }}"
                                class="w-full h-12 bg-transparent border-0 border-b border-main1/35 text-b2 text-main1 placeholder:text-main1/35 outline-none focus:border-main1 transition-colors"
                            >
                        </label>
                        <label class="flex flex-col gap-2.5 items-start min-w-0">
                            <span class="text-b3 text-main1">LAST NAME *</span>
                            <input
                                type="text"
                                name="last-name"
                                required
                                autocomplete="family-name"
                                placeholder="{{ $contactPlaceholders['lastName'] ?? '' }}"
                                class="w-full h-12 bg-transparent border-0 border-b border-main1/35 text-b2 text-main1 placeholder:text-main1/35 outline-none focus:border-main1 transition-colors"
                            >
                        </label>
                        <label class="flex flex-col gap-2.5 items-start min-w-0">
                            <span class="text-b3 text-main1">PHONE NUMBER *</span>
                            <input
                                type="tel"
                                name="phone"
                                required
                                autocomplete="tel"
                                placeholder="{{ $contactPlaceholders['phone'] ?? '' }}"
                                class="w-full h-12 bg-transparent border-0 border-b border-main1/35 text-b2 text-main1 placeholder:text-main1/35 outline-none focus:border-main1 transition-colors"
                            >
                        </label>
                        <label class="flex flex-col gap-2.5 items-start min-w-0">
                            <span class="text-b3 text-main1">EMAIL *</span>
                            <input
                                type="email"
                                name="email"
                                required
                                autocomplete="email"
                                placeholder="{{ $contactPlaceholders['email'] ?? '' }}"
                                class="w-full h-12 bg-transparent border-0 border-b border-main1/35 text-b2 text-main1 placeholder:text-main1/35 outline-none focus:border-main1 transition-colors"
                            >
                        </label>
                    </div>

                    <label class="w-full flex flex-col gap-2.5 items-start">
                        <span class="text-b3 text-main1">MESSAGE *</span>
                        <textarea
                            name="message"
                            required
                            rows="4"
                            placeholder="{{ $contactPlaceholders['message'] ?? '' }}"
                            class="w-full min-h-[112px] bg-transparent border-0 border-b border-main1/35 text-b2 text-main1 placeholder:text-main1/35 outline-none resize-y focus:border-main1 transition-colors py-3"
                        ></textarea>
                    </label>

                    <button type="submit" class="btn-primary">
                        <span>START A PROJECT</span>
                        <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
