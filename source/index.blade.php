@extends('_layouts.main')

@section('body')
    <main class="layout-grid inner-page-padding gap-8 items-center text-center">
        <div data-aos="fade-up" data-aos-duration="1000" class="bg-gray1 text-main1 p-8 rounded">
            <h1 class="text-ch1 font-medium text-main1 mb-4">公司名稱</h1>
            <p class="text-cb2 font-semibold text-gray4 mb-8">公司描述</p>

            <div class="flex gap-4 justify-center">
                <a href="/about/" class="btn-primary">
                    <span>Explore</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </main>
@endsection
