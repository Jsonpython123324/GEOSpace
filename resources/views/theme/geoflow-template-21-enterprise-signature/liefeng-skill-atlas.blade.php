<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f6f6f3">
  <meta name="description" content="Skill Atlas：基于 anbeime/skill 开源仓库的 AI Agent Skills 技能库。搜索、筛选、收藏并找到适合你的技能。">
  <title>探索技能 · Skill Atlas · 猎风 GEO</title>
  <link rel="canonical" href="{{ route('site.liefeng.atlas') }}">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect x='4' y='4' width='56' height='56' rx='16' fill='%23ffdc4a' stroke='%23111111' stroke-width='5'/%3E%3Cpath d='M19 34h26M32 21v26' stroke='%23111111' stroke-width='6' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="{{ asset('assets/liefeng/skill-atlas/style.css') }}">
  <script src="{{ asset('assets/liefeng/skill-atlas/app.js') }}" defer></script>
</head>
<body data-catalog-url="{{ asset('assets/liefeng/skill-atlas/skills.json') }}">
  <div class="atlas-backbar"><a href="{{ route('site.liefeng.skills') }}">← 返回猎风 GEO · 企业 Skills 定制</a><a href="{{ route('site.home') }}">猎风首页 ↗</a></div>
  <div class="site-shell">
    <header class="site-header" id="top">
      <a class="brand" href="#top" aria-label="Skill Atlas 首页"><span class="brand-mark" aria-hidden="true"><span></span><span></span></span><span>SKILL<span class="brand-light">ATLAS</span><sup>®</sup></span></a>
      <nav class="main-nav" aria-label="主导航">
        <a href="#explore">探索技能</a><a href="#how">如何使用</a><a href="#about">关于项目</a>
      </nav>
      <div class="header-actions"><a class="github-link" href="https://github.com/anbeime/skill" target="_blank" rel="noopener noreferrer" aria-label="前往 GitHub 仓库"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .8a11.2 11.2 0 0 0-3.54 21.82c.56.1.76-.24.76-.54v-2.1c-3.1.68-3.75-1.31-3.75-1.31-.5-1.27-1.23-1.61-1.23-1.61-1.01-.69.08-.68.08-.68 1.12.08 1.7 1.15 1.7 1.15 1 .1 1.69-.48 2.1-.87.1-.72.4-1.21.73-1.49-2.47-.28-5.06-1.23-5.06-5.52 0-1.22.43-2.22 1.14-3-.11-.28-.5-1.42.11-2.96 0 0 .94-.3 3.08 1.15a10.7 10.7 0 0 1 5.6 0c2.14-1.45 3.08-1.15 3.08-1.15.61 1.54.23 2.68.12 2.96.71.78 1.13 1.78 1.13 3 0 4.3-2.6 5.23-5.08 5.51.42.37.79 1.08.79 2.18v3.23c0 .3.2.65.77.54A11.2 11.2 0 0 0 12 .8Z"/></svg><span>GitHub</span></a><button class="menu-button" id="menuButton" type="button" aria-label="打开导航" aria-expanded="false"><span></span><span></span></button></div>
    </header>

    <main>
      <section class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
          <div class="eyebrow"><span class="eyebrow-dot"></span> THE OPEN SKILL DIRECTORY <span class="eyebrow-index">/ 001</span></div>
          <h1 id="hero-title">给你的 AI<br>装上<span class="scribble-wrap">真正<svg viewBox="0 0 300 26" preserveAspectRatio="none" aria-hidden="true"><path d="M3 18C72 5 208 7 296 17M38 23c96-10 186-7 232-3"/></svg></span><br><span class="highlight-word">会做事</span>的技能<span class="hero-period">.</span></h1>
          <p class="hero-desc">从灵感到执行，找到适合你的 Agent Skill。精选本地技能与开源项目，一处探索，随时开工。</p>
          <div class="hero-cta"><a class="button button-dark" href="#explore">开始探索 <span class="button-icon" aria-hidden="true">↗</span></a><span class="hero-hint">向下滚动，发现更多 <span aria-hidden="true">↓</span></span></div>
          <div class="hero-data"><div><strong id="statTotal">354</strong><span>收录技能</span></div><i></i><div><strong id="statLocal">89</strong><span>本地精选</span></div><i></i><div><strong>OPEN</strong><span>持续探索</span></div></div>
        </div>
        <div class="hero-art" aria-label="技能组合的动态插画">
          <div class="art-grid"></div><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
          <div class="art-cross cross-a">+</div><div class="art-cross cross-b">+</div><div class="art-cross cross-c">+</div>
          <div class="art-card art-card-main"><span class="art-card-kicker">YOUR AGENT IS READY</span><div class="art-face"><span class="eye"></span><span class="eye"></span><span class="smile"></span></div><span class="art-card-label">AI × SKILL <b>∞</b></span></div>
          <div class="float-tag tag-one"><span class="tag-icon">✦</span> 内容创作</div><div class="float-tag tag-two"><span class="tag-icon">⌘</span> 编程开发</div><div class="float-tag tag-three"><span class="tag-icon">◈</span> 自动化</div>
          <div class="art-note">SELECT A SKILL<br>UNLOCK A SUPERPOWER <span>↘</span></div>
        </div>
        <div class="hero-corner">BUILT FOR CURIOUS MINDS&nbsp; ✳ &nbsp;EST. 2026</div>
      </section>

      <div class="ticker" aria-label="技能分类展示"><div class="ticker-track"><span>WRITE BETTER <b>✳</b> BUILD FASTER <b>✳</b> CREATE MORE <b>✳</b> THINK DEEPER <b>✳</b> MAKE IT REAL <b>✳</b></span><span aria-hidden="true">WRITE BETTER <b>✳</b> BUILD FASTER <b>✳</b> CREATE MORE <b>✳</b> THINK DEEPER <b>✳</b> MAKE IT REAL <b>✳</b></span></div></div>

      <section class="intro-section reveal" aria-labelledby="intro-title"><div class="section-index">01 / THE IDEA</div><div class="intro-content"><h2 id="intro-title">一个好技能，<br><em>让想法更快落地。</em></h2><p>技能是交给 AI 的一份专业工作说明。它把流程、经验和工具打包，让你的 Agent 在写作、设计、分析、开发等任务里更进一步。</p></div><div class="intro-sticker" aria-hidden="true"><span>GOOD<br>IDEAS<br>NEED<br>TOOLS.</span><svg viewBox="0 0 100 100"><path d="M50 2 59 35 91 17 70 45 99 53 67 59 86 91 56 70 48 99 42 69 11 88 30 58 1 48 34 44 16 12 44 33Z"/></svg></div></section>

      <section class="explore-section" id="explore" aria-labelledby="explore-title"><div class="section-top reveal"><div><div class="section-index">02 / EXPLORE THE LIBRARY</div><h2 id="explore-title">找到你的下一项<span class="underline-mark">超能力</span><span class="small-star" aria-hidden="true">✳</span></h2></div><p>浏览开源技能，按你的任务挑选。<br>每个链接都能回到原始项目。</p></div>
        <div class="explore-toolbar"><label class="search-box"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.7" cy="10.7" r="6.7"/><path d="m16 16 5 5"/></svg><input id="searchInput" type="search" placeholder="搜索技能、用途、关键词..." aria-label="搜索技能"><kbd>/</kbd></label><div class="toolbar-right"><label class="select-wrap"><span>排序</span><select id="sortSelect" aria-label="技能排序"><option value="recommended">推荐优先</option><option value="stars">Star 最多</option><option value="recent">最近更新</option><option value="az">名称 A–Z</option></select></label><button id="favoritesButton" class="favorites-button" type="button" aria-pressed="false"><span aria-hidden="true">♡</span> 我的收藏 <b id="favoriteCount">0</b></button></div></div>
        <div class="filter-row"><div class="filter-label">来源</div><div class="source-tabs" role="group" aria-label="技能来源"><button class="source-tab active" data-source="all" type="button" aria-pressed="true">全部技能</button><button class="source-tab" data-source="本地精选" type="button" aria-pressed="false">本地精选</button><button class="source-tab" data-source="GitHub 索引" type="button" aria-pressed="false">GitHub 索引</button></div></div>
        <div class="filter-row category-row"><div class="filter-label">分类</div><div class="category-scroll" id="categoryFilters" role="group" aria-label="技能分类"></div></div>
        <div class="results-bar"><span id="resultCount">正在载入技能...</span><button id="clearFilters" type="button">重置筛选</button></div>
        <div class="skill-grid" id="skillGrid" aria-live="polite"></div><div class="empty-state" id="emptyState" hidden><div class="empty-symbol">?</div><h3>还没找到合适的技能</h3><p>换个关键词或清除筛选，再试一次。</p><button class="button button-dark" id="emptyReset" type="button">查看全部技能</button></div><div class="load-more-wrap"><button class="button button-outline" id="loadMore" type="button">查看更多技能 <span id="moreCount"></span></button></div>
      </section>

      <section class="how-section" id="how" aria-labelledby="how-title"><div class="how-heading reveal"><div class="section-index">03 / MAKE IT YOURS</div><h2 id="how-title">找到，然后<span>用起来。</span></h2><p>从发现到使用，只需走过这三步。</p></div><div class="steps"><article class="step reveal"><span class="step-number">01</span><div class="step-icon">⌕</div><h3>探索技能</h3><p>根据任务搜索，按分类与来源缩小范围，收藏感兴趣的项目。</p></article><article class="step reveal"><span class="step-number">02</span><div class="step-icon">▣</div><h3>了解详情</h3><p>阅读简介与原始仓库说明，确认适用环境、依赖和许可证。</p></article><article class="step reveal"><span class="step-number">03</span><div class="step-icon">↗</div><h3>安装使用</h3><p>复制项目地址，按照项目自身的安装说明，将技能加入你的 Agent。</p></article></div></section>

      <section class="source-section reveal" id="about" aria-labelledby="about-title"><div class="source-left"><div class="section-index">04 / OPEN BY DESIGN</div><h2 id="about-title">来自开源，<br>回到开源<span class="yellow-dot">.</span></h2><p>本网站展示的数据整理自 <a href="https://github.com/anbeime/skill" target="_blank" rel="noopener noreferrer">anbeime/skill</a>。我们保留原始项目链接，方便你查看完整文档、作者说明与最新版本。数据快照日期：<span id="snapshotDate">2026-11-30</span>。</p><a class="button button-light" href="https://github.com/anbeime/skill" target="_blank" rel="noopener noreferrer">查看源仓库 <span class="button-icon" aria-hidden="true">↗</span></a></div><div class="source-graphic" aria-hidden="true"><div class="graphic-ring ring-a">OPEN&nbsp; SOURCE&nbsp; OPEN&nbsp; SOURCE&nbsp; OPEN&nbsp; SOURCE&nbsp; </div><div class="graphic-core">✳</div><div class="graphic-label">SHARE WHAT YOU KNOW</div></div></section>
    </main>
    <footer class="site-footer"><div class="footer-main"><a class="brand footer-brand" href="#top"><span class="brand-mark" aria-hidden="true"><span></span><span></span></span><span>SKILL<span class="brand-light">ATLAS</span><sup>®</sup></span></a><p>为每一个好想法，找到合适的技能。</p><a href="#top">回到顶部 ↑</a></div><div class="footer-bottom"><span>© 2026 SKILL ATLAS. COMMUNITY EDITION.</span><span>数据来源：<a href="https://github.com/anbeime/skill" target="_blank" rel="noopener noreferrer">anbeime/skill</a> · <a href="https://creativecommons.org/licenses/by-nc/4.0/" target="_blank" rel="noopener noreferrer">CC BY-NC 4.0</a> · 已接入猎风 GEO</span></div></footer>
  </div>
  <dialog class="skill-dialog" id="skillDialog" aria-labelledby="dialogTitle"><button class="dialog-close" id="dialogClose" type="button" aria-label="关闭详情">×</button><div class="dialog-inner"><span class="dialog-kicker" id="dialogSource"></span><div class="dialog-header"><div><h2 id="dialogTitle"></h2><p class="dialog-name" id="dialogName"></p></div><button id="dialogFavorite" class="dialog-favorite" type="button" aria-label="收藏技能">♡</button></div><div class="dialog-tags" id="dialogTags"></div><p class="dialog-description" id="dialogDescription"></p><div class="install-box" id="installBox" hidden><span>通用安装命令</span><div><code id="installCommand"></code><button id="copyCommand" type="button">复制</button></div></div><div class="dialog-meta" id="dialogMeta"></div><div class="dialog-actions"><a class="button button-dark" id="dialogLink" target="_blank" rel="noopener noreferrer">查看源文件 <span class="button-icon" aria-hidden="true">↗</span></a><button class="button button-outline" id="copyLink" type="button">复制项目地址</button></div><p class="dialog-footnote">命令基于通用 skills CLI，安装前请阅读源项目说明并确认兼容性、权限与依赖。</p></div></dialog>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
