---
title: Contact us
description: Ready to develop your next tent project? Contact Camptec for OEM and ODM consultations.
---
@extends('_layouts.main')

@section('body')
@php
    $contactPage = $page->asArray($page->contactPage ?? []);
    $banner = $page->asArray($contactPage['banner'] ?? []);
@endphp

    @include('_components.page-banner', [
        'type' => 'text',
        'title' => 'Contact us',
        'intro' => $banner['intro'] ?? '',
        'crumbs' => [['name' => 'Contact']],
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Contact content - 諮詢表單
         ---------------------------------------------------------------------- --}}
    <div id="content">
        @include('_components.contact-section', [
            'eyebrowNum' => '',
            'eyebrow' => 'START A PROJECT',
            'formAction' => '/contact/',
            'sectionId' => 'contact-form',
        ])
    </div>
@endsection
