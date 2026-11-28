@php
    $liefengArticles = $homeArticles
        ->filter(fn ($article) => str_starts_with((string) ($article->slug ?? ''), 'liefeng-'))
        ->take(4);
@endphp

<section class="lf-hero">
    <div class="ent-shell lf-hero__grid">
        <div>
            <span class="lf-kicker">LIEFENG GEO · 猎风 GEO</span>
            <h1>让值得信任的品牌信息，<span>成为 AI 回答的可靠依据。</span></h1>
            <p class="lf-lead">猎风 GEO 面向需要长期经营专业声誉的团队，梳理品牌事实、建设知识内容、优化发布路径，并持续观察 AI 搜索中的提及与引用。</p>
            <div class="lf-actions">
                <a class="lf-button lf-button--solid" href="#contact">联系猎风团队 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                <a class="lf-button lf-button--outline" href="#services">了解服务方法</a>
            </div>
            <p class="lf-hero__note">以可核实的信息为基础，不承诺特定模型的固定排名。</p>
        </div>
        <div class="lf-hero__panel" aria-label="猎风 GEO 工作路径">
            <div class="lf-panel__top"><span>猎风 GEO 工作路径</span><span class="lf-panel__dot"></span></div>
            <ol class="lf-path">
                <li><span>01</span><div><strong>诊断现状</strong><small>梳理目标问题、已有内容与 AI 回答中的品牌呈现</small></div></li>
                <li><span>02</span><div><strong>建立事实源</strong><small>整理服务、证据、问答和可公开引用的信息</small></div></li>
                <li><span>03</span><div><strong>生产与分发</strong><small>把知识转为可阅读、可检索、可维护的内容</small></div></li>
                <li><span>04</span><div><strong>持续复盘</strong><small>跟踪提及、引用、访问与线索，调整下一轮工作</small></div></li>
            </ol>
            <p class="lf-panel__caption">从真实知识出发，按可验证的证据迭代。</p>
        </div>
    </div>
</section>

<section class="lf-section" id="services">
    <div class="ent-shell">
        <div class="lf-section__head">
            <div><span class="lf-kicker">WHAT WE DO</span><h2>我们提供的服务</h2></div>
            <p>把 GEO 拆成可以执行和复盘的工作，而不是一次性的文章生成。</p>
        </div>
        <div class="lf-card-grid lf-card-grid--four">
            <article class="lf-card"><span class="lf-card__index">01 / 诊断</span><h3>AI 可见性诊断</h3><p>定义目标客户的真实提问，检查品牌信息在搜索及大模型回答中的可见情况，形成问题清单。</p></article>
            <article class="lf-card"><span class="lf-card__index">02 / 知识</span><h3>品牌知识资产</h3><p>整理公司、服务、方法、常见问题和可核实证据，建立统一的事实来源与更新机制。</p></article>
            <article class="lf-card"><span class="lf-card__index">03 / 内容</span><h3>内容工程与分发</h3><p>围绕用户问题组织文章和页面，审核事实与引用，再发布到适合被发现的自有渠道。</p></article>
            <article class="lf-card"><span class="lf-card__index">04 / 复盘</span><h3>持续监测与迭代</h3><p>观察品牌提及、来源引用、自然访问和有效咨询，用变化指导下一轮内容与页面调整。</p></article>
        </div>
    </div>
</section>

<section class="lf-section lf-section--tint" id="projects">
    <div class="ent-shell">
        <div class="lf-section__head">
            <div><span class="lf-kicker">TEAM PROJECTS</span><h2>团队正在建设的项目</h2></div>
            <p>以下是猎风团队的内部实践与方法建设，当前不作为客户案例展示。</p>
        </div>
        <div class="lf-card-grid lf-card-grid--three">
            <article class="lf-project"><span class="lf-status">本地演示</span><h3>猎风 GEO 服务站</h3><p>把服务方法、团队介绍、知识文章和咨询入口组织为可浏览的品牌站点。</p><a href="{{ route('site.about') }}">查看团队介绍 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-project"><span class="lf-status">内部建设</span><h3>品牌知识资产库</h3><p>整理猎风的定位、服务边界和常见问题，建立内容撰写前可核对的事实材料。</p><a href="{{ route('site.home').'#updates' }}">查看相关内容 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-project"><span class="lf-status">方法验证</span><h3>AI 可见性基线</h3><p>设计问题集与记录方法，用品牌提及、引用来源及有效咨询观察后续变化。</p><a href="{{ route('site.home').'#contact' }}">交流诊断方法 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
        </div>
    </div>
</section>

<section class="lf-section" id="updates">
    <div class="ent-shell">
        <div class="lf-section__head">
            <div><span class="lf-kicker">TEAM UPDATES</span><h2>团队动态与观点</h2></div>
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
