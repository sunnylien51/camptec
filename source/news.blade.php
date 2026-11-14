---
title: 最新消息
description: 最新消息
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'enTitle' => 'NEWS',
        'zhTitle' => '最新消息',
        'crumbs' => [['name' => '最新消息']],
    ])

    <section class="layout-grid inner-page-padding">
        <div class="max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-cb2 text-gray4">在此放入最新消息內容。若需要文章列表，再改用 Jigsaw collections。</p>
        </div>
    </section>
@endsection
