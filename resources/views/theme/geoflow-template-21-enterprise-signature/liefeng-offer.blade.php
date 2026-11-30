@extends('theme.geoflow-template-21-enterprise-signature.layout')

@section('bodyClass', 'lf-offer-body')

@php
    $offer = match ($offerPage) {
        'fde' => [
            'eyebrow' => 'FDE / FORWARD DEPLOYED ENGINEER',
            'lead' => '让工程能力',
            'accent' => '进入业务现场。',
            'intro' => 'FDE 是前线部署工程师的协作方式。猎风团队与品牌、内容和技术负责人共同梳理问题，把知识、流程和衡量方法接到实际业务，而不只交付一组页面。',
            'diagram' => ['业务问题', '品牌事实', '可运行流程', '持续复盘'],
            'statement' => '从一次诊断开始，形成团队自己能够继续运行的 GEO 工作方式。',
            'sectionLabel' => 'HOW WE WORK',
            'sectionTitle' => '一起定义问题，一起交付流程',
            'sectionCopy' => 'FDE 从现有业务和资料出发。先确认哪些用户问题值得回答，再把证据、内容、发布和复盘连成一条可执行路径。',
            'steps' => [
                ['对齐业务场景', '访谈团队并整理目标客户、真实提问、现有渠道和可用资料，明确优先级。'],
                ['建设知识与内容链路', '归集品牌事实与来源，设计内容模板、人工审核节点和站点发布路径。'],
                ['交接与迭代', '形成操作说明和问题清单，用提及、引用、访问与咨询记录变化，安排下一轮调整。'],
            ],
            'outcomeTitle' => '项目交付看得见',
            'outcomes' => ['目标问题与可见性基线', '品牌事实与证据清单', '内容及审核工作流', '发布与复盘节奏'],
            'note' => '具体协作范围在项目启动前共同确认；页面所述为服务方法，不代表已完成的客户案例。',
        ],
        'systems' => [
            'eyebrow' => 'GEOSPACE / INTELLIGENT SYSTEMS',
            'lead' => '把模型接入',
            'accent' => '可信内容流程。',
            'intro' => 'GEOSpace 是猎风团队使用的 GEO 内容运营工作台。模型负责辅助检索和生成，品牌知识、人工审核与发布记录负责让内容有来源、有边界、可追踪。',
            'diagram' => ['知识来源', '外部模型', '人工审核', '站点与渠道'],
            'statement' => '一个模型可以生成文字；一套系统负责让文字与品牌事实、审核责任和发布结果保持连接。',
            'sectionLabel' => 'SYSTEM ARCHITECTURE',
            'sectionTitle' => '从知识到分发的闭环',
            'sectionCopy' => '按任务选择合适的外部模型与 Embedding 服务，再把结果纳入品牌知识、文章质检、人工审核和多渠道分发流程。模型供应商可更换，事实来源与审核记录需要留在团队手中。',
            'steps' => [
                ['知识资产', '导入并整理企业资料、方法文档与常见问题，让内容生产有可核对的来源。'],
                ['模型辅助', '外部对话模型可辅助草稿和改写；Embedding 模型用于语义检索，均需在后台单独配置。'],
                ['审核与运营', '检查引文和表述，人工放行后发布到官网或已连接的渠道，再观察可见性与访问。'],
            ],
            'outcomeTitle' => '系统能力围绕运营展开',
            'outcomes' => ['知识库与内容资产', '模型与提示词配置', '质量检查和人工审核', '分发记录与可见性分析'],
            'note' => '模型能力取决于实际接入的服务和权限；本页面不表示所有模型已配置或已产生效果。',
        ],
        default => [
            'eyebrow' => 'SOLUTIONS / BZ LIEFENG',
            'lead' => '围绕真实场景，',
            'accent' => '设计答案路径。',
            'intro' => '不同品牌需要被理解的方式不同。猎风从客户提问、可核实的事实和现有渠道出发，组合诊断、知识建设、内容工程与持续复盘。',
            'diagram' => ['目标人群', '关键问题', '可信页面', '观察反馈'],
            'statement' => '方案从“谁在问、问什么、凭什么相信”开始，而不是从批量生成文章开始。',
            'sectionLabel' => 'SCENARIOS',
            'sectionTitle' => '三类常见的建设场景',
            'sectionCopy' => '每个场景都以现有信息为起点，先建立清楚的事实与问题地图，再决定哪些页面、文章或渠道值得投入。',
            'steps' => [
                ['企业品牌表达', '统一公司、产品、服务与资质的公开表述，让大模型和潜在客户能够找到一致的信息。'],
                ['专业服务获客', '把方法、适用边界和常见决策问题写清楚，形成能支持咨询沟通的知识页面。'],
                ['多站点内容运营', '为官网与自有站点建立主题、审核、发布和维护节奏，避免内容版本分散。'],
            ],
            'outcomeTitle' => '每个方案都包含',
            'outcomes' => ['目标问题与受众定义', '事实来源和内容结构', '发布渠道与审核责任', '可见性和咨询复盘'],
            'note' => '具体方案按品牌资料、渠道权限和项目目标确定；不承诺特定模型中的固定排名。',
        ],
    };
    $relatedOffers = [
        'fde' => ['label' => 'FDE 联合实施', 'description' => '工程师与业务团队一起落地。'],
        'systems' => ['label' => '智能系统与模型', 'description' => '了解 GEOSpace 的内容运营链路。'],
        'solutions' => ['label' => '解决方案', 'description' => '从品牌场景选择建设路径。'],
    ];
@endphp

@section('content')
<article class="lf-offer lf-offer--{{ $offerPage }}">
    <header class="lf-offer__hero">
        <div class="ent-shell lf-offer__hero-inner">
            <div class="lf-offer__copy">
                <span class="lf-kicker">{{ $offer['eyebrow'] }}</span>
                <h1>{{ $offer['lead'] }}<br><em>{{ $offer['accent'] }}</em></h1>
                <p>{{ $offer['intro'] }}</p>
                <div class="lf-actions">
                    <a class="lf-button lf-button--solid" href="#approach">了解工作方式</a>
                    <a class="lf-button lf-button--outline" href="#contact">联系猎风团队</a>
                </div>
            </div>
            <div class="lf-offer__space" aria-label="{{ $offer['diagram'][0] }}到{{ $offer['diagram'][3] }}的工作路径">
                <div class="lf-offer__rings" aria-hidden="true"></div>
                <span class="lf-offer__space-center">L<span>F</span></span>
                @foreach($offer['diagram'] as $index => $label)
                    <span class="lf-offer__node lf-offer__node--{{ $index + 1 }}"><small>0{{ $index + 1 }}</small>{{ $label }}</span>
                @endforeach
            </div>
        </div>
    </header>

    <section class="lf-offer__manifesto">
        <div class="ent-shell"><span class="lf-kicker">THE POINT OF VIEW</span><p>{{ $offer['statement'] }}</p></div>
    </section>

    <section class="lf-offer__approach" id="approach">
        <div class="ent-shell">
            <div class="lf-offer__section-head"><span class="lf-kicker">{{ $offer['sectionLabel'] }}</span><h2>{{ $offer['sectionTitle'] }}</h2><p>{{ $offer['sectionCopy'] }}</p></div>
            <div class="lf-offer__steps">
                @foreach($offer['steps'] as $index => $step)
                    <article class="lf-offer__step"><span>0{{ $index + 1 }}</span><h3>{{ $step[0] }}</h3><p>{{ $step[1] }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="lf-offer__output">
        <div class="ent-shell lf-offer__output-inner">
            <div><span class="lf-kicker">WHAT YOU GET</span><h2>{{ $offer['outcomeTitle'] }}</h2><p>{{ $offer['note'] }}</p></div>
            <ul>@foreach($offer['outcomes'] as $item)<li>{{ $item }}</li>@endforeach</ul>
        </div>
    </section>

    <nav class="lf-offer__related" aria-label="更多服务内容">
        <div class="ent-shell"><span class="lf-kicker">EXPLORE MORE</span><div class="lf-offer__related-grid">
            @foreach($relatedOffers as $key => $related)
                @if($key !== $offerPage)
                    <a href="{{ route('site.liefeng.'.$key) }}"><strong>{{ $related['label'] }}</strong><span>{{ $related['description'] }}</span><i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                @endif
            @endforeach
        </div></div>
    </nav>
    @include('theme.geoflow-template-21-enterprise-signature.partials.liefeng-contact')
</article>
@endsection
