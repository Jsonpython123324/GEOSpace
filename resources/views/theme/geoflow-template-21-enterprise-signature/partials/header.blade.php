@php
    $currentPath = request()->path();
    $isHome = $currentPath === '' || $currentPath === '/';
    $repositoryUrl = 'https://github.com/yaojingang/GEOFlow';
@endphp

<header class="ent-header" data-ent-header>
    @if($siteName === '猎风 GEO')
    <div class="ent-demo-bar">
        <div class="ent-shell ent-demo-bar__inner">
            <span class="ent-demo-dot" aria-hidden="true"></span>
            <span>猎风 GEO · 团队服务与实践</span>
        </div>
    </div>
    @else
    <div class="ent-demo-bar">
        <div class="ent-shell ent-demo-bar__inner">
            <span class="ent-demo-dot" aria-hidden="true"></span>
            <span>企业官网模板预览</span>
            <span>客户、案例、覆盖与指标均为演示信息</span>
        </div>
    </div>
    @endif

    <div class="ent-shell ent-header__row">
        <a href="{{ route('site.home') }}" class="ent-brand" aria-label="{{ $siteName }}">
            @if(!empty($siteLogo))
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="ent-brand__logo">
            @else
                <span class="ent-brand__mark" aria-hidden="true">
                    <span>{{ $siteName === '猎风 GEO' ? '猎' : 'G' }}</span>
                </span>
                <span class="ent-brand__name">{{ $siteName }}</span>
            @endif
        </a>

        <nav class="ent-nav {{ $siteName === '猎风 GEO' ? 'lf-primary-nav' : '' }}" aria-label="主要导航">
            @if($siteName === '猎风 GEO')
            <a href="{{ route('site.home') }}" class="{{ $isHome ? 'is-active' : '' }}">首页</a>
            <details class="lf-nav-group" data-lf-nav-group>
                <summary class="{{ request()->routeIs('site.liefeng.fde', 'site.liefeng.solutions') ? 'is-active' : '' }}">服务与方案 <span aria-hidden="true">⌄</span></summary>
                <div class="lf-nav-group__menu">
                    <a href="{{ route('site.home').'#services' }}">合作方式 <small>从当前问题选择起点</small></a>
                    <a href="{{ route('site.liefeng.solutions') }}" class="{{ request()->routeIs('site.liefeng.solutions') ? 'is-active' : '' }}">GEO 解决方案 <small>让品牌进入可信答案</small></a>
                    <a href="{{ route('site.liefeng.fde') }}" class="{{ request()->routeIs('site.liefeng.fde') ? 'is-active' : '' }}">FDE 联合实施</a>
                </div>
            </details>
            <a href="{{ route('site.liefeng.systems') }}" class="{{ request()->routeIs('site.liefeng.systems') ? 'is-active' : '' }}">GEOSpace</a>
            <details class="lf-nav-group" data-lf-nav-group>
                <summary class="{{ request()->routeIs('site.liefeng.skills', 'site.liefeng.atlas') ? 'is-active' : '' }}">企业 Skills 定制 <span aria-hidden="true">⌄</span></summary>
                <div class="lf-nav-group__menu">
                    <a href="{{ route('site.liefeng.skills') }}" class="{{ request()->routeIs('site.liefeng.skills') ? 'is-active' : '' }}">定制服务 <small>把企业方法变成 AI 能力</small></a>
                    <a href="{{ route('site.liefeng.atlas').'#explore' }}">探索技能 <small>搜索、筛选与收藏</small></a>
                    <a href="{{ route('site.liefeng.atlas').'#how' }}">如何使用 <small>从发现到安装</small></a>
                    <a href="{{ route('site.liefeng.atlas').'#about' }}">关于项目 <small>来源与数据说明</small></a>
                </div>
            </details>
            <details class="lf-nav-group" data-lf-nav-group>
                <summary class="{{ request()->routeIs('site.about') ? 'is-active' : '' }}">团队与实践 <span aria-hidden="true">⌄</span></summary>
                <div class="lf-nav-group__menu">
                    <a href="{{ route('site.about') }}" class="{{ request()->routeIs('site.about') ? 'is-active' : '' }}">认识猎风 <small>团队与工作原则</small></a>
                    <a href="{{ route('site.home').'#capabilities' }}">能力图谱 <small>按任务探索猎风能力</small></a>
                    <a href="{{ route('site.home').'#projects' }}">团队项目</a>
                    <a href="{{ route('site.home').'#updates' }}">研究笔记</a>
                </div>
            </details>
            @else
            <a href="{{ route('site.home') }}" data-nav-item="home" class="{{ $isHome ? 'is-active' : '' }}">{{ __('front.nav.home') }}</a>
            <a href="{{ route('site.home').'#platform' }}">平台</a>
            <a href="{{ route('site.home').'#ecosystem' }}">开源生态</a>
            @foreach($navCategories->take(2) as $categoryItem)
                <a href="{{ route('site.category', $categoryItem->slug) }}" class="{{ request()->is('category/'.$categoryItem->slug) ? 'is-active' : '' }}">{{ $categoryItem->name }}</a>
            @endforeach
            <a href="{{ route('site.about') }}" class="{{ request()->routeIs('site.about') ? 'is-active' : '' }}">关于</a>
        @include('site.partials.topic-navigation')
            @endif
            </nav>

        <div class="ent-header__actions">
            <button
                type="button"
                class="ent-search-trigger"
                data-ent-search-open
                aria-label="打开搜索"
                aria-expanded="false"
                aria-controls="ent-search-panel"
            >
                <i data-lucide="search" aria-hidden="true"></i>
            </button>
            @if($siteName === '猎风 GEO')
                <a href="{{ route('site.lead-forms.show', 'liefeng-ai-diagnostic') }}" class="lf-header-contact">申请品牌诊断 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
                <a href="{{ route('admin.entry') }}" class="ent-header__repository lf-admin-entry" aria-label="进入管理后台"><i data-lucide="lock-keyhole" aria-hidden="true"></i><span>管理后台</span></a>
            @else
                <a href="{{ $repositoryUrl }}" class="ent-header__repository" target="_blank" rel="noopener noreferrer"><i data-lucide="code-2" aria-hidden="true"></i><span>开源仓库</span></a>
            @endif
            <button
                type="button"
                class="ent-menu-trigger"
                data-ent-menu-trigger
                aria-expanded="false"
                aria-controls="ent-mobile-nav"
                aria-label="打开导航"
            >
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div id="ent-search-panel" class="ent-search-panel" data-ent-search-panel hidden>
        <div class="ent-shell ent-search-panel__inner">
            <form method="get" action="{{ route('site.home') }}" class="ent-search-form" role="search">
                <i data-lucide="search" aria-hidden="true"></i>
                <label class="sr-only" for="ent-site-search">{{ __('site.search_placeholder') }}</label>
                <input id="ent-site-search" type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('site.search_placeholder') }}" data-ent-search-input>
                <button type="submit">{{ __('site.search_button') }}</button>
            </form>
            <button type="button" class="ent-search-close" data-ent-search-close aria-label="关闭搜索">
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <nav id="ent-mobile-nav" class="ent-mobile-nav" data-ent-mobile-nav aria-label="移动导航" hidden>
        <div class="ent-shell ent-mobile-nav__inner">
            @if($siteName === '猎风 GEO')
            <a href="{{ route('site.home') }}">首页</a>
            <a href="{{ route('site.lead-forms.show', 'liefeng-ai-diagnostic') }}">申请 AI 品牌诊断</a>
            <details class="lf-mobile-group" {{ request()->routeIs('site.liefeng.fde', 'site.liefeng.solutions') ? 'open' : '' }}>
                <summary>服务与方案</summary>
                <div><a href="{{ route('site.home').'#services' }}">合作方式</a><a href="{{ route('site.liefeng.solutions') }}">GEO 解决方案</a><a href="{{ route('site.liefeng.fde') }}">FDE 联合实施</a></div>
            </details>
            <a href="{{ route('site.liefeng.systems') }}" class="{{ request()->routeIs('site.liefeng.systems') ? 'is-active' : '' }}">GEOSpace</a>
            <details class="lf-mobile-group" {{ request()->routeIs('site.liefeng.skills', 'site.liefeng.atlas') ? 'open' : '' }}>
                <summary>企业 Skills 定制</summary>
                <div><a href="{{ route('site.liefeng.skills') }}">定制服务</a><a href="{{ route('site.liefeng.atlas').'#explore' }}">探索技能</a><a href="{{ route('site.liefeng.atlas').'#how' }}">如何使用</a><a href="{{ route('site.liefeng.atlas').'#about' }}">关于项目</a></div>
            </details>
            <details class="lf-mobile-group" {{ request()->routeIs('site.about') ? 'open' : '' }}>
                <summary>团队与实践</summary>
                <div><a href="{{ route('site.about') }}">认识猎风</a><a href="{{ route('site.home').'#capabilities' }}">能力图谱</a><a href="{{ route('site.home').'#projects' }}">团队项目</a><a href="{{ route('site.home').'#updates' }}">研究笔记</a></div>
            </details>
            <a href="{{ route('site.home').'#contact' }}">联系团队</a>
            <a href="{{ route('admin.entry') }}">管理后台</a>
            @else
            <a href="{{ route('site.home') }}" data-nav-item="home" class="{{ $isHome ? 'is-active' : '' }}">{{ __('front.nav.home') }}</a>
            <a href="{{ route('site.home').'#platform' }}">平台</a>
            <a href="{{ route('site.home').'#ecosystem' }}">开源生态</a>
            @foreach($navCategories as $categoryItem)
                <a href="{{ route('site.category', $categoryItem->slug) }}" class="{{ request()->is('category/'.$categoryItem->slug) ? 'is-active' : '' }}">{{ $categoryItem->name }}</a>
            @endforeach
            <a href="{{ route('site.about') }}" class="{{ request()->routeIs('site.about') ? 'is-active' : '' }}">关于 GEOFlow</a>
            <a href="{{ $repositoryUrl }}" target="_blank" rel="noopener noreferrer">GitHub 开源仓库</a>
            @include('site.partials.topic-navigation')
            @endif
        </div>
    </nav>
</header>
