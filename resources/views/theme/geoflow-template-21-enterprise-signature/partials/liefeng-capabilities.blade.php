@php
    $capabilities = [
        ['group' => '诊断', 'title' => 'AI 可见性基线', 'description' => '用真实用户问题检查品牌提及、引用来源与答案质量，先看清当前位置。', 'href' => route('site.home').'#services', 'mark' => '01'],
        ['group' => '诊断', 'title' => '用户问题地图', 'description' => '整理目标客户的提问方式，明确优先回答的主题与决策场景。', 'href' => route('site.liefeng.solutions'), 'mark' => '02'],
        ['group' => '知识', 'title' => '品牌事实档案', 'description' => '把公司、服务、方法和证据归入统一的事实来源，减少表述冲突。', 'href' => route('site.about'), 'mark' => '03'],
        ['group' => '知识', 'title' => '知识库与检索', 'description' => '组织可追溯的知识材料；需要语义检索时，再接入相应的 Embedding 模型。', 'href' => route('site.liefeng.systems'), 'mark' => '04'],
        ['group' => '内容', 'title' => '内容工程', 'description' => '围绕问题设计页面、文章和专题，让每项主张都有清楚的依据。', 'href' => route('site.liefeng.solutions'), 'mark' => '05'],
        ['group' => '内容', 'title' => '模型辅助与质检', 'description' => '外部模型可协助起草，质量检查与人工审核把关事实和发布语境。', 'href' => route('site.liefeng.systems'), 'mark' => '06'],
        ['group' => '分发', 'title' => '站点与渠道分发', 'description' => '把已审核的内容发布到官网与已连接渠道，保留版本和发布记录。', 'href' => route('site.liefeng.systems'), 'mark' => '07'],
        ['group' => '衡量', 'title' => '可见性复盘', 'description' => '持续观察提及、引用、访问和有效咨询，决定下一轮优化方向。', 'href' => route('site.home').'#services', 'mark' => '08'],
        ['group' => '交付', 'title' => 'FDE 联合实施', 'description' => '让工程与业务团队共同建立可以持续运行的 GEO 工作方式。', 'href' => route('site.liefeng.fde'), 'mark' => '09'],
        ['group' => '交付', 'title' => '定制企业 Skills', 'description' => '把企业知识、任务规则和审核边界封装为可测试的 AI 工作能力。', 'href' => route('site.liefeng.skills'), 'mark' => '10'],
    ];
@endphp

<section class="lf-atlas" id="capabilities" data-lf-atlas aria-labelledby="lf-atlas-title">
    <div class="ent-shell">
        <div class="lf-atlas__head ent-reveal">
            <div><span class="lf-kicker">THE GEO CAPABILITY ATLAS</span><h2 id="lf-atlas-title">找到下一项<br><em>值得建设的能力。</em></h2></div>
            <p>把猎风的 GEO 工作方法整理为可搜索、可筛选的能力图谱。按当前任务探索，每一项都连接到具体的服务或系统说明。</p>
        </div>

        <div class="lf-atlas__toolbar">
            <label class="lf-atlas__search" for="lf-capability-search"><i data-lucide="search" aria-hidden="true"></i><span class="sr-only">搜索 GEO 能力</span><input id="lf-capability-search" type="search" placeholder="搜索能力、任务或关键词" autocomplete="off" data-lf-atlas-search><kbd aria-hidden="true">/</kbd></label>
            <span class="lf-atlas__toolbar-note">按你的当前任务，缩小探索范围。</span>
        </div>
        <div class="lf-atlas__filters" role="group" aria-label="能力分类">
            @foreach(['全部', '诊断', '知识', '内容', '分发', '衡量', '交付'] as $group)
                <button type="button" data-lf-atlas-filter="{{ $group }}" aria-pressed="{{ $group === '全部' ? 'true' : 'false' }}" class="{{ $group === '全部' ? 'is-active' : '' }}">{{ $group }}</button>
            @endforeach
        </div>
        <div class="lf-atlas__status"><p role="status" aria-live="polite" data-lf-atlas-count>共 {{ count($capabilities) }} 项能力</p><button type="button" data-lf-atlas-reset hidden>重置筛选</button></div>

        <div class="lf-atlas__grid" data-lf-atlas-grid>
            @foreach($capabilities as $capability)
                <article class="lf-atlas__card" data-lf-atlas-card data-group="{{ $capability['group'] }}" data-search="{{ $capability['title'].' '.$capability['description'].' '.$capability['group'] }}">
                    <div class="lf-atlas__card-top"><span class="lf-atlas__mark" aria-hidden="true">{{ $capability['mark'] }}</span><span>{{ $capability['group'] }}</span></div>
                    <h3><a href="{{ $capability['href'] }}">{{ $capability['title'] }}</a></h3>
                    <p>{{ $capability['description'] }}</p>
                    <div class="lf-atlas__card-bottom"><span>BZ LIEFENG / GEO</span><span aria-hidden="true">↗</span></div>
                </article>
            @endforeach
        </div>
        <div class="lf-atlas__empty" data-lf-atlas-empty hidden><strong>没有找到匹配的能力</strong><p>试试其他关键词，或清除当前筛选。</p><button type="button" data-lf-atlas-empty-reset>查看全部能力</button></div>

        <aside class="lf-atlas__bridge ent-reveal" aria-labelledby="lf-atlas-bridge-title">
            <div><span class="lf-kicker">TEAM LAB / SKILL ATLAS</span><h3 id="lf-atlas-bridge-title">从 GEO 工作流，继续探索 AI Skills。</h3><p>团队的 Skill Atlas 用于发现和研究 Agent Skills。这里展示猎风自己的 GEO 能力；外部技能库由团队独立维护，目前需要团队帐号登录。</p></div>
            <a href="https://skill-atlas-anbeime-20261130.qweq2323.chatgpt.site/#explore" target="_blank" rel="noopener noreferrer">团队成员访问 Skill Atlas</a>
        </aside>
    </div>
</section>
