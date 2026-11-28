@extends('theme.geoflow-template-21-enterprise-signature.layout')

@section('bodyClass', 'ent-body--article ent-body--about')

@push('head')
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $aboutSchema = !empty($isBrandedAbout) ? [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'AboutPage',
            'name' => '关于猎风 GEO',
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.about'),
            'mainEntity' => [
                $schemaAtType => 'Organization',
                'name' => '猎风 GEO',
                'url' => route('site.home'),
            ],
        ] : [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'AboutPage',
            'name' => '关于 GEOFlow',
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.about'),
            'mainEntity' => [
                $schemaAtType => 'SoftwareApplication',
                'name' => 'GEOFlow',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => $repositoryUrl,
            ],
        ];
    @endphp
    <x-json-ld :data="$aboutSchema" />
@endpush

@section('content')
    @if(!empty($isBrandedAbout))
    <article class="lf-about">
        <header class="lf-about__hero">
            <div class="ent-shell">
                <span class="lf-kicker">ABOUT / BZ LIEFENG</span>
                <h1>把事实放在<br><em>表达之前。</em></h1>
                <p>猎风 GEO 围绕真实、可核实的品牌知识，设计从诊断到内容、分发与复盘的 GEO 工作方法。每一项对外表达，都应当有清晰的来源与边界。</p>
                <a class="lf-button lf-button--outline" href="{{ route('site.home').'#contact' }}">联系团队 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            </div>
        </header>
        <section class="lf-section">
            <div class="ent-shell lf-about__intro">
                <div><span class="lf-kicker">OUR FOCUS</span><h2>我们在做什么</h2></div>
                <div>
                    <p>猎风 GEO 关注品牌在 AI 搜索与问答场景中被发现、理解和引用的过程。我们的工作从梳理事实开始：明确品牌提供什么服务、服务谁、哪些内容有证据支持，以及用户会如何提问。</p>
                    <p>在此基础上，我们组织知识页面与文章，审查表述和引用，安排自有渠道发布，并通过品牌提及、来源引用、访问与咨询持续复盘。</p>
                </div>
            </div>
        </section>
        <section class="lf-section lf-section--tint">
            <div class="ent-shell">
                <div class="lf-section__head"><div><span class="lf-kicker">CURRENT WORK</span><h2>当前团队项目</h2></div><p>这些是内部建设和方法验证项目，尚无可公开展示的客户效果数据。</p></div>
                <div class="lf-card-grid lf-card-grid--three">
                    <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 01</span><span class="lf-status">本地演示</span></div><h3>猎风 GEO 服务站</h3><p>展示服务说明、团队信息、知识文章与咨询入口，验证品牌信息的公开呈现方式。</p></article>
                    <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 02</span><span class="lf-status">内部建设</span></div><h3>品牌知识资产库</h3><p>整理定位、服务边界和常见问题，为后续内容生产提供统一的事实来源。</p></article>
                    <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 03</span><span class="lf-status">方法验证</span></div><h3>AI 可见性基线</h3><p>设计问题集和记录方式，观察品牌提及及引用来源如何随内容建设变化。</p></article>
                </div>
            </div>
        </section>
        <section class="lf-section">
            <div class="ent-shell lf-about__intro">
                <div><span class="lf-kicker">HOW WE WORK</span><h2>工作原则</h2></div>
                <div><p>先确认事实与证据，再生成和发布内容；把有效咨询与长期可见性纳入复盘；对外展示的方法、项目状态和结果均保持可核对。</p><p><a class="lf-inline-link" href="{{ route('site.home').'#updates' }}">阅读团队动态与观点 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></p></div>
            </div>
        </section>
        @include('theme.geoflow-template-21-enterprise-signature.partials.liefeng-contact')
    </article>
    @else
    <article class="ent-article ent-about">
        <header class="ent-article-hero ent-about-hero">
            <div class="ent-article-shell">
                <span class="ent-about-hero__label">开源项目</span>
                <h1>关于 GEOFlow</h1>
                <p class="ent-article-hero__excerpt">
                    把可信知识、AI 内容工程与多站点分发连接起来，为持续运营的 GEO 内容资产提供一套开放的工作流。
                </p>
                <div class="ent-about-hero__actions">
                    <a href="#about-purpose" class="ent-text-link">
                        了解项目
                        <i data-lucide="arrow-down" aria-hidden="true"></i>
                    </a>
                    <a href="{{ $repositoryUrl }}" class="ent-text-link" target="_blank" rel="noopener noreferrer">
                        GitHub 仓库
                        <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </header>

        <div class="ent-article-layout ent-about-layout">
            <div id="ent-article-content" class="ent-prose ent-about-prose" data-ent-article-content>
                @include('site.partials.about-content')
            </div>

            <aside class="ent-article-toc" data-ent-article-toc aria-labelledby="ent-about-toc-title" hidden>
                <h2 id="ent-about-toc-title">页面目录</h2>
                <nav aria-label="关于页面段落" data-ent-toc-list></nav>
            </aside>
        </div>
    </article>
    @endif
@endsection
