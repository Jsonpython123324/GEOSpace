@extends('site.layout')

@push('head')
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $aboutSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'AboutPage',
            'name' => $aboutTitle ?? '关于 GEOFlow',
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.about'),
        ];
    @endphp
    <x-json-ld :data="$aboutSchema" />
@endpush

@section('content')
    <div class="site-container article-page px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
        <article class="article-shell article-detail-shell">
            <div class="article-detail-pad">
                <header class="article-rail mb-10">
                    @if(empty($isHostedAbout) && empty($isBrandedAbout))
                        <p class="text-sm font-medium text-blue-600 mb-4">开源项目</p>
                    @endif
                    <h1 class="article-hero-title font-semibold text-gray-900 mb-4 leading-tight">{{ $aboutTitle ?? '关于 GEOFlow' }}</h1>
                    @if(!empty($isHostedAbout) || !empty($isBrandedAbout))
                        <p class="article-kicker text-gray-600 max-w-3xl whitespace-pre-line">{{ $aboutContent !== '' ? $aboutContent : $pageDescription }}</p>
                        @if($contactEmail !== '')
                            <p class="mt-6 text-sm text-gray-600">联系邮箱：<a class="text-blue-600 hover:text-blue-800" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>
                        @endif
                    @else
                        <p class="article-kicker text-gray-600 max-w-3xl">
                            把可信知识、AI 内容工程与多站点分发连接起来，为持续运营的 GEO 内容资产提供一套开放的工作流。
                        </p>
                    @endif
                    @if(empty($isHostedAbout) && empty($isBrandedAbout))
                    <a href="{{ $repositoryUrl }}" class="inline-flex items-center mt-6 text-blue-600 font-medium" target="_blank" rel="noopener noreferrer">
                        GitHub 仓库
                        <i data-lucide="arrow-up-right" class="w-4 h-4 ml-2" aria-hidden="true"></i>
                    </a>
                    @endif
                </header>

                @if(!empty($isBrandedAbout))
                <div class="article-prose article-rail max-w-none">
                    <h2>我们的工作方法</h2>
                    <p>从可核验的品牌事实开始，建立目标客户的问题集，检查网站与内容基础，再按同一采样方法持续复测。每项公开陈述都应有来源、审核人和更新记录。</p>
                    <ol>
                        <li>诊断品牌提及、引用来源与页面可访问性。</li>
                        <li>整理品牌知识、服务说明和常见问题。</li>
                        <li>审校并发布内容，记录版本与依据。</li>
                        <li>结合回答、访问和合格线索复盘。</li>
                    </ol>
                    <p>我们不承诺第三方 AI 产品的固定排名或提及率。具体服务范围与交付计划需在项目启动前确认。</p>
                    <p><a href="{{ url('/article/liefeng-geo-method') }}">阅读完整服务方法</a></p>
                    <p><a href="{{ route('site.lead-forms.show', 'liefeng-consultation') }}">填写服务咨询表单</a></p>
                </div>
                @elseif(empty($isHostedAbout))
                <div class="article-prose article-rail max-w-none">
                    @include('site.partials.about-content')
                </div>
                @endif
            </div>
        </article>
    </div>
@endsection
