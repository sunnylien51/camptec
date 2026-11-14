---
title: 使用者條款
description: 使用者條款
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'enTitle' => 'TERMS',
        'zhTitle' => '使用者條款',
        'crumbs' => [['name' => '使用者條款']],
    ])

    <section class="layout-grid inner-page-padding">
        <div class="max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-cb2 text-gray4">在此放入使用者條款內容。</p>
        </div>
    </section>
@endsection
