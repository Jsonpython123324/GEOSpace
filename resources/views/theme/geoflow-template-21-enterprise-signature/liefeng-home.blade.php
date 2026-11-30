@php
    $liefengArticles = $homeArticles
        ->filter(fn ($article) => str_starts_with((string) ($article->slug ?? ''), 'liefeng-'))
        ->take(4);
@endphp

<section class="lf-hero">
    <div class="lf-hero__texture" aria-hidden="true"></div>
    <div class="lf-orbit" aria-hidden="true">
        <div class="lf-orbit__halo"></div>
        <div class="lf-orbit__card lf-orbit__card--source">
            <span class="lf-orbit__micro">01 / VERIFIED SOURCE</span>
            <strong>品牌事实<br>档案</strong>
            <div class="lf-orbit__source-lines"><i></i><i></i><i></i><i></i></div>
            <small>BZ LIEFENG · GEO</small>
        </div>
        <div class="lf-orbit__card lf-orbit__card--matrix">
            <span class="lf-orbit__micro">KNOWLEDGE / 02</span>
            <div class="lf-orbit__matrix-art"><i></i><i></i><i></i></div>
            <strong>知识有结构</strong>
        </div>
        <div class="lf-orbit__card lf-orbit__card--question">
            <span class="lf-orbit__micro">03 / USER INTENT</span>
            <strong>人们真正<br>在问什么？</strong>
            <span class="lf-orbit__question-mark">？</span>
        </div>
        <div class="lf-orbit__card lf-orbit__card--signal">
            <span class="lf-orbit__micro">04 / OBSERVATION</span>
            <div class="lf-orbit__signal-art"><i></i><i></i><i></i><i></i><i></i><i></i></div>
            <strong>持续观察变化</strong>
            <small>提及 · 引用 · 访问 · 咨询</small>
        </div>
        <div class="lf-orbit__card lf-orbit__card--index"><span>LF</span><small>INFORMATION<br>HAS A PLACE.</small></div>
    </div>
    <div class="ent-shell lf-hero__grid">
        <div class="lf-hero__copy">
            <div class="lf-hero__eyebrow"><span class="lf-hero__eyebrow-line" aria-hidden="true"></span><span>BZ LIEFENG / GEO STUDIO</span></div>
            <p class="lf-hero__overline">品牌信息工程 · 生成式搜索可见性</p>
            <h1>让品牌信息<br><em>有坐标。</em></h1>
            <p class="lf-hero__statement">让每一次引用，都有依据。</p>
            <p class="lf-lead">猎风 GEO 将分散的品牌事实，组织成可理解、可引用、可持续更新的知识空间。以诊断、内容工程与持续复盘，建立值得信任的 AI 搜索存在感。</p>
            <div class="lf-actions">
                <a class="lf-button lf-button--solid" href="#contact">讨论你的品牌 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                <a class="lf-button lf-button--outline" href="#services">探索服务路径 <i data-lucide="arrow-down-right" aria-hidden="true"></i></a>
            </div>
            <p class="lf-hero__note"><span aria-hidden="true">✳</span> 以可核实的信息为基础，不承诺特定模型的固定排名。</p>
        </div>
    </div>
    <div class="ent-shell lf-hero__principles" aria-label="猎风 GEO 工作原则">
        <span>01 / 事实可核验</span><span>02 / 内容可追溯</span><span>03 / 效果可复盘</span>
    </div>
</section>

<div class="lf-ticker" aria-label="猎风 GEO 工作链路"><div class="lf-ticker__track" aria-hidden="true"><span>品牌事实 <b>✳</b> 问题地图 <b>✳</b> 知识工程 <b>✳</b> 人工审核 <b>✳</b> 可信分发 <b>✳</b> 持续复盘 <b>✳</b></span><span>品牌事实 <b>✳</b> 问题地图 <b>✳</b> 知识工程 <b>✳</b> 人工审核 <b>✳</b> 可信分发 <b>✳</b> 持续复盘 <b>✳</b></span></div></div>

<section class="lf-statement">
    <div class="ent-shell lf-statement__inner">
        <span class="lf-kicker">THE LIEFENG APPROACH</span>
        <p>大模型如何理解一个品牌，取决于它能找到什么、读懂什么，以及能否<span>核实这些信息。</span></p>
        <a href="{{ route('site.about') }}" aria-label="了解猎风 GEO 的工作原则"><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
    </div>
</section>

<section class="lf-explore" aria-labelledby="lf-explore-title">
    <div class="ent-shell">
        <div class="lf-explore__head"><span class="lf-kicker">EXPLORE LIEFENG</span><h2 id="lf-explore-title">从方法，到系统，<br><em>再到你的场景。</em></h2><p>找到与你当前阶段最相关的一条路径，继续了解猎风如何把品牌信息变成可运营的知识资产。</p></div>
        <div class="lf-explore__links">
            <a href="{{ route('site.liefeng.fde') }}"><span class="lf-explore__number">01 / SERVICE</span><strong>FDE 联合实施</strong><span>让工程能力进入业务现场</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            <a href="{{ route('site.liefeng.systems') }}"><span class="lf-explore__number">02 / PLATFORM</span><strong>智能系统与模型</strong><span>把模型接入可信内容流程</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            <a href="{{ route('site.liefeng.solutions') }}"><span class="lf-explore__number">03 / SOLUTIONS</span><strong>解决方案</strong><span>围绕真实场景设计答案路径</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

@include('theme.geoflow-template-21-enterprise-signature.partials.liefeng-capabilities')

<section class="lf-section" id="services">
    <div class="ent-shell">
        <div class="lf-section__head ent-reveal">
            <div><span class="lf-kicker">01 / WHAT WE DO</span><h2>从品牌事实到<span>可信答案</span></h2></div>
            <p>一套有顺序、可执行、可复盘的 GEO 工作方法。每一步都有明确的输入、产出与判断依据。</p>
        </div>
        <div class="lf-card-grid lf-card-grid--four">
            <article class="lf-card"><span class="lf-card__index">01 / DIAGNOSE</span><span class="lf-card__glyph" aria-hidden="true">↗</span><h3>AI 可见性诊断</h3><p>定义目标客户的真实提问，检查品牌信息在搜索及大模型回答中的可见情况，形成问题清单。</p><span class="lf-card__footer">找到品牌当前的位置</span></article>
            <article class="lf-card"><span class="lf-card__index">02 / FOUNDATION</span><span class="lf-card__glyph" aria-hidden="true">✳</span><h3>品牌知识资产</h3><p>整理公司、服务、方法、常见问题和可核实证据，建立统一的事实来源与更新机制。</p><span class="lf-card__footer">形成可靠的事实基础</span></article>
            <article class="lf-card"><span class="lf-card__index">03 / DISTRIBUTION</span><span class="lf-card__glyph" aria-hidden="true">↗</span><h3>内容工程与分发</h3><p>围绕用户问题组织文章和页面，审核事实与引用，再发布到适合被发现的自有渠道。</p><span class="lf-card__footer">让信息进入公开空间</span></article>
            <article class="lf-card"><span class="lf-card__index">04 / INTELLIGENCE</span><span class="lf-card__glyph" aria-hidden="true">◉</span><h3>持续监测与迭代</h3><p>观察品牌提及、来源引用、自然访问和有效咨询，用变化指导下一轮内容与页面调整。</p><span class="lf-card__footer">用变化校准下一步</span></article>
        </div>
    </div>
</section>

<section class="lf-section lf-section--tint" id="projects">
    <div class="ent-shell">
        <div class="lf-section__head ent-reveal">
            <div><span class="lf-kicker">02 / TEAM PROJECTS</span><h2>让方法在<span>项目中落地</span></h2></div>
            <p>以下是猎风团队的内部实践与方法建设，当前不作为客户案例展示。</p>
        </div>
        <div class="lf-card-grid lf-card-grid--three">
            <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 01</span><span class="lf-status">本地演示</span></div><h3>猎风 GEO 服务站</h3><p>把服务方法、团队介绍、知识文章和咨询入口组织为可浏览的品牌站点。</p><a href="{{ route('site.about') }}">查看团队介绍 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 02</span><span class="lf-status">内部建设</span></div><h3>品牌知识资产库</h3><p>整理猎风的定位、服务边界和常见问题，建立内容撰写前可核对的事实材料。</p><a href="{{ route('site.home').'#updates' }}">查看相关内容 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 03</span><span class="lf-status">方法验证</span></div><h3>AI 可见性基线</h3><p>设计问题集与记录方法，用品牌提及、引用来源及有效咨询观察后续变化。</p><a href="{{ route('site.home').'#contact' }}">交流诊断方法 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
        </div>
    </div>
</section>

<section class="lf-section" id="updates">
    <div class="ent-shell">
        <div class="lf-section__head ent-reveal">
            <div><span class="lf-kicker">03 / JOURNAL</span><h2>持续记录，<span>持续校准</span></h2></div>
            <p>围绕 GEO 方法、服务选择、衡量方式和知识建设，持续记录我们的思考。</p>
        </div>
        <div class="lf-update-list">
            @forelse($liefengArticles as $article)
                <a class="lf-update" href="{{ $siteUrls->article($article) }}">
                    <span class="lf-update__date">{{ ($article->published_at ?? $article->created_at)?->format('Y.m.d') }}</span>
                    <strong>{{ $article->title }}</strong>
                    <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                </a>
            @empty
                <p class="lf-update__empty">团队内容正在整理中。</p>
            @endforelse
        </div>
    </div>
</section>

@include('theme.geoflow-template-21-enterprise-signature.partials.liefeng-contact')
