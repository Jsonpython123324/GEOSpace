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
                <h1>一条好答案，<br><em>经得起追问。</em></h1>
                <p>猎风 GEO 研究品牌如何进入 AI 搜索与问答，也参与企业把知识和 AI 用进日常工作。我们从客户问题出发，为每项对外表述找到来源、负责人和更新方式。</p>
                <a class="lf-button lf-button--outline" href="{{ route('site.home').'#services' }}">了解合作方式 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            </div>
        </header>
        <section class="lf-section">
            <div class="ent-shell lf-about__intro">
                <div><span class="lf-kicker">OUR POINT OF VIEW</span><h2>我们如何看待 GEO</h2></div>
                <div>
                    <p>当用户问“谁能解决这个问题”时，品牌需要的不只是更多文章，而是一组能被找到、读懂和核实的事实。公司是谁、适合谁、有什么证据、何时更新，都应有清楚的出处。</p>
                    <p>因此，我们把 GEO 视作持续维护的品牌信息工程：研究提问，整理依据，设计公开页面与内容，观察引用和咨询，再回到资料源头修正。</p>
                </div>
            </div>
        </section>
        <section class="lf-section lf-section--tint lf-about__checks" aria-labelledby="lf-about-checks-title">
            <div class="ent-shell">
                <div class="lf-section__head"><div><span class="lf-kicker">BEFORE WE PUBLISH</span><h2 id="lf-about-checks-title">一条内容，先过三个问题。</h2></div><p>这套检查也用于猎风自己的公开表达；没有来源或责任人的主张，会留在待核实清单中。</p></div>
                <div class="lf-about__check-list">
                    <div><span>01 / SOURCE</span><strong>事实从哪来？</strong><p>找到原始资料、公开页面或负责人的确认记录。</p></div>
                    <div><span>02 / BOUNDARY</span><strong>它适用于谁？</strong><p>写明服务对象、条件和限制，避免把局部经验写成普遍结论。</p></div>
                    <div><span>03 / OWNER</span><strong>谁负责更新？</strong><p>为页面与知识资产指定维护方式，信息变化后能及时修正。</p></div>
                </div>
            </div>
        </section>
        <section class="lf-section">
            <div class="ent-shell lf-about__intro">
                <div><span class="lf-kicker">HOW WE JOIN YOUR TEAM</span><h2>团队如何参与</h2></div>
                <div>
                    <p>先与业务负责人定义目标问题和可用资料；再由内容、产品与工程视角共同设计事实库、发布路径或企业 Skills；最后把操作方式、审核责任和复盘节奏交还给团队。</p>
                    <p>GEOSpace 是这套工作方式的内容工作台，FDE 用于进入业务现场解决具体问题。工具与服务都围绕同一件事：让信息可核查，让过程可接续。</p>
                    <p><a class="lf-inline-link" href="{{ route('site.liefeng.fde') }}">了解 FDE 联合实施 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></p>
                </div>
            </div>
        </section>
        <aside class="lf-about__lab">
            <div class="ent-shell"><span class="lf-kicker">OPEN WORK / HONEST STATUS</span><h2>我们先在自己的项目里实践。</h2><p>GEOSpace、Skill Atlas 与猎风服务站是当前可说明的团队项目。现阶段没有可公开核验的客户效果数据；我们会把项目状态与研究笔记如实展示。</p><div><a href="{{ route('site.home').'#projects' }}">查看团队项目</a><a href="{{ route('site.home').'#updates' }}">阅读研究笔记</a></div></div>
        </aside>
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
