@extends('site.layout')

@php
    $isLiefengConsultation = $leadForm->slug === 'liefeng-consultation' && $siteTitle === '猎风 GEO';
@endphp

@section('bodyClass', $isLiefengConsultation ? 'lf-form-page' : '')

@if($isLiefengConsultation)
    @push('styles')
        <link rel="stylesheet" href="{{ asset('themes/geoflow-template-21-enterprise-signature/liefeng-consultation.css') }}?v=20261128b">
    @endpush
@endif

@section('content')
    @if($isLiefengConsultation)
    <div class="lf-form-shell">
        <div class="lf-form-intro">
            <span>CONTACT / BZ LIEFENG</span>
            <h1>从一个真实问题，<br>开始交流。</h1>
            <p>告诉我们你的业务领域、目标客户，以及最希望被准确回答的问题。猎风团队会从可核实的品牌事实和可执行的内容路径开始讨论。</p>
            <a href="{{ route('site.home') }}"><i data-lucide="arrow-left" aria-hidden="true"></i> 返回猎风首页</a>
        </div>
        <div class="lf-form-panel">
            @include('site.partials.lead-form', ['leadForm' => $leadForm, 'embedded' => true])
        </div>
    </div>
    @else
    <div class="site-container px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl">
            @include('site.partials.lead-form', ['leadForm' => $leadForm])
        </div>
    </div>
    @endif
@endsection
