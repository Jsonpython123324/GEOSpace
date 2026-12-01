@extends('theme.geoflow-template-21-enterprise-signature.layout')

@section('bodyClass', 'lf-diagnostic-body')

@push('head')
    <link rel="stylesheet" href="{{ asset('themes/geoflow-template-21-enterprise-signature/liefeng-diagnostic.css') }}?v=20261201d">
@endpush

@section('content')
<article class="lf-diagnostic-page">
    <div class="ent-shell lf-diagnostic-page__grid">
        <div class="lf-diagnostic-page__intro">
            <a class="lf-diagnostic-page__back" href="{{ route('site.home') }}"><i data-lucide="arrow-left" aria-hidden="true"></i> 返回猎风首页</a>
            <span class="lf-kicker">AI BRAND DIAGNOSTIC / BZ LIEFENG</span>
            <h1>从真实提问出发，<br><em>看清品牌在 AI 答案里的位置。</em></h1>
            <p>写下品牌名称和客户可能向 AI 提出的 1–3 个问题。猎风团队会先核对诊断范围，再安排可复查的问答观察。</p>
            <a class="lf-diagnostic-page__jump" href="#diagnostic-form">开始填写申请 <i data-lucide="arrow-down-right" aria-hidden="true"></i></a>
            <ol class="lf-diagnostic-page__steps">
                <li><span>01</span><strong>界定问题</strong><small>确认品牌、目标客户和问题表达</small></li>
                <li><span>02</span><strong>记录现状</strong><small>观察提及、表述、引用与竞品差异</small></li>
                <li><span>03</span><strong>确定先后</strong><small>明确值得优先补齐的品牌信息</small></li>
            </ol>
            <p class="lf-diagnostic-page__note">这是诊断申请表。提交后由团队人工核对并回复，不会即时生成报告或保证模型排名。</p>
        </div>
        <div class="lf-diagnostic-page__form" id="diagnostic-form">
            @include('site.partials.lead-form', ['leadForm' => $leadForm, 'embedded' => true])
        </div>
    </div>
</article>
@endsection
