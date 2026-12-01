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
            <p class="lf-lead">一个品牌被 AI 提及时，答案从哪里来？猎风把用户真实提问、企业可核实的事实与公开内容连接起来，让团队知道该回答什么、依据是什么、发布后怎样修正。</p>
            <div class="lf-actions">
                <a class="lf-button lf-button--solid" href="{{ route('site.lead-forms.show', 'liefeng-ai-diagnostic') }}">申请 AI 品牌诊断 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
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

<section class="lf-diagnostic" id="diagnostic" aria-labelledby="lf-diagnostic-title">
    <div class="ent-shell lf-diagnostic__grid">
        <div class="lf-diagnostic__copy">
            <span class="lf-diagnostic__eyebrow">AI BRAND DIAGNOSTIC / 01</span>
            <h2 id="lf-diagnostic-title">先看 AI 如何回答，<br><em>再决定品牌怎么行动。</em></h2>
            <p>从你的品牌和真实客户问题出发，观察 AI 回答中的提及、表述与引用，再决定哪些信息需要补齐。</p>
            <a class="lf-diagnostic__action" href="{{ route('site.lead-forms.show', 'liefeng-ai-diagnostic') }}">即刻申请 AI 品牌诊断 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            <small>提交需求后由猎风团队核对诊断范围；此入口不会即时生成报告。</small>
        </div>
        <div class="lf-diagnostic__sequence" aria-label="品牌诊断步骤">
            <div><span>01 / INPUT</span><strong>品牌与客户问题</strong><p>提供品牌名称、官网和客户可能向 AI 提出的真实问题。</p></div>
            <div><span>02 / OBSERVE</span><strong>回答与来源</strong><p>对照固定问题，记录品牌提及、描述准确性和引用来源。</p></div>
            <div><span>03 / PRIORITIZE</span><strong>优先行动</strong><p>判断先补事实、改页面，还是调整内容与分发路径。</p></div>
        </div>
    </div>
</section>

<section class="lf-statement">
    <div class="ent-shell lf-statement__inner">
        <span class="lf-kicker">THE LIEFENG APPROACH</span>
        <p>先找到客户真正会问的问题，再决定该整理哪份资料、建设哪一页内容。<span>这是猎风每个项目的起点。</span></p>
        <a href="{{ route('site.about') }}" aria-label="了解猎风 GEO 的工作原则"><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
    </div>
</section>

<section class="lf-explore" aria-labelledby="lf-explore-title">
    <div class="ent-shell">
        <div class="lf-explore__head"><span class="lf-kicker">START WITH THE PROBLEM</span><h2 id="lf-explore-title">你现在卡在<br><em>哪一步？</em></h2><p>不同问题需要不同的入口。先看清阻碍，再决定是做 GEO、整理知识，还是把 AI 接进工作流。</p></div>
        <div class="lf-explore__links">
            <a href="{{ route('site.liefeng.solutions') }}"><span class="lf-explore__number">01 / VISIBILITY</span><strong>客户提问时，品牌没有出现</strong><span>从问题地图与可见性诊断开始</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            <a href="{{ route('site.liefeng.systems') }}"><span class="lf-explore__number">02 / KNOWLEDGE</span><strong>资料很多，答案却不一致</strong><span>把事实、来源和审核放进同一条链路</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
            <a href="{{ route('site.liefeng.skills') }}"><span class="lf-explore__number">03 / EXECUTION</span><strong>接入了 AI，却难以真正复用</strong><span>用企业 Skills 固化任务与边界</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

<section class="lf-section" id="services">
    <div class="ent-shell">
        <div class="lf-section__head ent-reveal">
            <div><span class="lf-kicker">01 / WAYS TO WORK TOGETHER</span><h2>三种合作方式，<span>从不同起点进入。</span></h2></div>
            <p>服务按当前问题组织。每项工作都以明确的输入、可检查的交付物和下一步判断结束。</p>
        </div>
        <div class="lf-service-ledger">
            <article class="lf-service-ledger__row"><span class="lf-service-ledger__index">01 / 看清位置</span><div><h3>AI 可见性诊断</h3><p>适合还不确定品牌在哪些提问中缺席、被谁引用的团队。用目标客户的真实问题建立基线，找到值得优先回答的空白。</p><small>交付 · 问题集 / 提及与引用记录 / 优先级清单</small></div><a href="{{ route('site.liefeng.solutions') }}" aria-label="了解 AI 可见性诊断方案"><i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-service-ledger__row"><span class="lf-service-ledger__index">02 / 建立依据</span><div><h3>品牌知识与内容工程</h3><p>适合资料分散、对外说法不一的团队。把产品、服务和证据整理成有版本的事实来源，再围绕客户问题建设页面与文章。</p><small>交付 · 事实档案 / 来源索引 / 内容结构与审核规则</small></div><a href="{{ route('site.liefeng.systems') }}" aria-label="了解品牌知识与内容工程"><i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-service-ledger__row"><span class="lf-service-ledger__index">03 / 交给团队</span><div><h3>FDE 与企业 Skills</h3><p>适合希望把 GEO 和 AI 从单次项目变成日常能力的团队。工程师与业务负责人一起设计工作流、技能边界、验收和交接。</p><small>交付 · 可运行流程 / 企业 Skill 规格 / 测试与复盘方法</small></div><a href="{{ route('site.liefeng.fde') }}" aria-label="了解 FDE 与企业 Skills"><i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
        </div>
    </div>
</section>

@include('theme.geoflow-template-21-enterprise-signature.partials.liefeng-capabilities')

<section class="lf-section lf-section--tint" id="projects">
    <div class="ent-shell">
        <div class="lf-section__head ent-reveal">
            <div><span class="lf-kicker">02 / WORK IN PROGRESS</span><h2>先把自己的<span>工作方式做出来。</span></h2></div>
            <p>这里展示团队正在使用或建设的项目。项目状态如实标注，不作为客户效果案例。</p>
        </div>
        <div class="lf-card-grid lf-card-grid--three">
            <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 01</span><span class="lf-status">团队工作台</span></div><h3>GEOSpace</h3><p>把品牌资料、模型辅助、人工审核、站点发布与记录连接起来，检验一条内容工作流能否持续运行。</p><a href="{{ route('site.liefeng.systems') }}">了解系统链路 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 02</span><span class="lf-status">站内可用</span></div><h3>Skill Atlas</h3><p>在站内探索 Agent Skills：按任务搜索、筛选、收藏，查看详情并追溯原始项目。</p><a href="{{ route('site.liefeng.atlas').'#explore' }}">探索技能 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
            <article class="lf-project"><div class="lf-project__top"><span>PROJECT / 03</span><span class="lf-status">持续建设</span></div><h3>猎风 GEO 服务站</h3><p>将服务边界、方法、研究笔记和咨询入口放到同一个公开站点，持续校对自己的品牌表达。</p><a href="{{ route('site.about') }}">认识猎风 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></article>
        </div>
    </div>
</section>

<section class="lf-section" id="updates">
    <div class="ent-shell">
        <div class="lf-section__head ent-reveal">
            <div><span class="lf-kicker">03 / RESEARCH NOTES</span><h2>把判断过程<span>写出来。</span></h2></div>
            <p>每篇笔记围绕一个具体问题：哪些事实值得公开、怎样衡量可见性，以及一项服务该如何验收。</p>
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
