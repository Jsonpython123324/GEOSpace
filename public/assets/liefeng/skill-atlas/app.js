(() => {
  'use strict';
  const $ = (selector) => document.querySelector(selector);
  const state = { skills: [], search: '', source: 'all', group: 'all', sort: 'recommended', favoritesOnly: false, page: 1, pageSize: 12, selected: null };
  const glyphs = ['✳','✦','⌘','◈','▧','⌁','✻','◉'];
  const groupOrder = ['全部分类','内容与设计','开发与工具','Agent 与 AI','自动化','文档与数据','商业与营销','安全与研究','其他'];
  let toastTimer;

  function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
  }
  function formatNumber(value) {
    return Number(value).toLocaleString('zh-CN');
  }
  function formatDate(value) {
    if (!value) return '—';
    if (/^\d{4}-\d{2}-\d{2}/.test(value)) return value.slice(0, 10);
    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? value.slice(0, 10) : date.toISOString().slice(0, 10);
  }
  function favoriteIds() {
    try { return new Set(JSON.parse(localStorage.getItem('skillAtlasFavorites') || '[]')); }
    catch { return new Set(); }
  }
  function setFavorite(id) {
    const favorites = favoriteIds();
    if (favorites.has(id)) favorites.delete(id); else favorites.add(id);
    localStorage.setItem('skillAtlasFavorites', JSON.stringify([...favorites]));
    $('#favoriteCount').textContent = String(favorites.size);
    if (state.selected?.id === id) updateDialogFavorite();
    renderSkills();
  }
  function showToast(message) {
    const toast = $('#toast');
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
  }
  function matchesSearch(skill, query) {
    if (!query) return true;
    const haystack = [skill.title, skill.name, skill.description, skill.category, skill.group, ...(skill.tags || [])].join(' ').toLocaleLowerCase();
    return query.split(/\s+/).filter(Boolean).every(term => haystack.includes(term));
  }
  function filteredSkills() {
    const favorites = favoriteIds();
    const query = state.search.trim().toLocaleLowerCase();
    const filtered = state.skills.filter(skill =>
      (state.source === 'all' || skill.source === state.source) &&
      (state.group === 'all' || skill.group === state.group) &&
      (!state.favoritesOnly || favorites.has(skill.id)) &&
      matchesSearch(skill, query)
    );
    filtered.sort((a,b) => {
      if (state.sort === 'stars') return (b.stars || 0) - (a.stars || 0) || a.name.localeCompare(b.name);
      if (state.sort === 'recent') return String(b.updated || '').localeCompare(String(a.updated || '')) || a.name.localeCompare(b.name);
      if (state.sort === 'az') return a.name.localeCompare(b.name);
      return (a.source === '本地精选' ? -1 : 0) - (b.source === '本地精选' ? -1 : 0) || (b.stars || 0) - (a.stars || 0);
    });
    return filtered;
  }
  function createCard(skill, index, favorites) {
    const card = document.createElement('article');
    card.className = 'skill-card';
    card.innerHTML = `<div class="card-top"><div class="card-icon" aria-hidden="true">${glyphs[index % glyphs.length]}</div><button class="card-favorite ${favorites.has(skill.id) ? 'active' : ''}" type="button" aria-label="${favorites.has(skill.id) ? '取消收藏' : '收藏'} ${escapeHTML(skill.title)}" title="收藏技能">${favorites.has(skill.id) ? '♥' : '♡'}</button></div><div class="card-category">${escapeHTML(skill.group)} / ${escapeHTML(skill.category)}</div><h3 class="card-title"><button class="card-title-button" type="button">${escapeHTML(skill.title)}</button></h3><p class="card-desc">${escapeHTML(skill.description)}</p><div class="card-bottom"><span class="card-source">${escapeHTML(skill.source)}</span>${skill.stars ? `<span class="card-stars">★ ${formatNumber(skill.stars)}</span>` : ''}<button class="card-open" type="button" aria-label="查看 ${escapeHTML(skill.title)} 详情">↗</button></div>`;
    card.querySelector('.card-favorite').addEventListener('click', () => setFavorite(skill.id));
    card.querySelector('.card-title-button').addEventListener('click', () => openSkill(skill));
    card.querySelector('.card-open').addEventListener('click', () => openSkill(skill));
    return card;
  }
  function renderSkills() {
    const filtered = filteredSkills();
    const shown = filtered.slice(0, state.page * state.pageSize);
    const grid = $('#skillGrid');
    const fragment = document.createDocumentFragment();
    const favorites = favoriteIds();
    shown.forEach((skill, index) => fragment.appendChild(createCard(skill, index, favorites)));
    grid.replaceChildren(fragment);
    $('#resultCount').innerHTML = `找到 <strong>${formatNumber(filtered.length)}</strong> 项技能 · 已显示 ${formatNumber(shown.length)} 项`;
    $('#emptyState').hidden = filtered.length !== 0;
    const remaining = filtered.length - shown.length;
    $('#loadMore').hidden = remaining <= 0;
    $('#moreCount').textContent = remaining > 0 ? `(${formatNumber(remaining)} 项待浏览)` : '';
  }
  function renderGroups() {
    const counts = new Map();
    state.skills.filter(skill => state.source === 'all' || skill.source === state.source).forEach(skill => counts.set(skill.group, (counts.get(skill.group) || 0) + 1));
    if (state.group !== 'all' && !counts.has(state.group)) state.group = 'all';
    const container = $('#categoryFilters');
    container.replaceChildren();
    groupOrder.filter(group => group === '全部分类' || counts.has(group)).forEach(group => {
      const key = group === '全部分类' ? 'all' : group;
      const button = document.createElement('button');
      button.type = 'button';
      button.className = `category-chip ${state.group === key ? 'active' : ''}`;
      button.setAttribute('aria-pressed', String(state.group === key));
      button.textContent = group === '全部分类' ? `全部分类 ${state.source === 'all' ? state.skills.length : [...counts.values()].reduce((a,b)=>a+b,0)}` : `${group} ${counts.get(group)}`;
      button.addEventListener('click', () => { state.group = key; state.page = 1; renderGroups(); renderSkills(); });
      container.appendChild(button);
    });
  }
  function updateDialogFavorite() {
    const active = state.selected && favoriteIds().has(state.selected.id);
    $('#dialogFavorite').classList.toggle('active', Boolean(active));
    $('#dialogFavorite').textContent = active ? '♥' : '♡';
    $('#dialogFavorite').setAttribute('aria-label', active ? '取消收藏技能' : '收藏技能');
  }
  function openSkill(skill) {
    state.selected = skill;
    $('#dialogSource').textContent = `${skill.source} / ${skill.group}`;
    $('#dialogTitle').textContent = skill.title;
    $('#dialogName').textContent = skill.name;
    $('#dialogDescription').textContent = skill.description;
    $('#dialogTags').replaceChildren(...(skill.tags || []).map(tag => { const node = document.createElement('span'); node.textContent = tag; return node; }));
    $('#dialogMeta').innerHTML = `<div><span>原始分类</span><strong>${escapeHTML(skill.category)}</strong></div><div><span>最近更新</span><strong>${escapeHTML(formatDate(skill.updated))}</strong></div><div><span>GitHub Stars</span><strong>${skill.stars ? formatNumber(skill.stars) : '—'}</strong></div><div><span>许可证</span><strong>${escapeHTML(skill.license || '请查看源项目')}</strong></div>`;
    $('#dialogLink').href = skill.url;
    $('#dialogLink').firstChild.textContent = skill.has_source_file ? '查看源文件 ' : '查看项目 ';
    let command = '';
    try {
      const repoUrl = new URL(skill.repo || skill.url);
      const parts = repoUrl.pathname.split('/').filter(Boolean);
      if (repoUrl.hostname === 'github.com' && parts.length >= 2) command = `npx skills add ${parts[0]}/${parts[1]}`;
    } catch { /* Keep the source link available if a listing has no CLI target. */ }
    $('#installBox').hidden = !command;
    $('#installCommand').textContent = command;
    updateDialogFavorite();
    $('#skillDialog').showModal();
  }
  function resetFilters() {
    state.search = ''; state.source = 'all'; state.group = 'all'; state.sort = 'recommended'; state.favoritesOnly = false; state.page = 1;
    $('#searchInput').value = ''; $('#sortSelect').value = 'recommended';
    $('#favoritesButton').classList.remove('active'); $('#favoritesButton').setAttribute('aria-pressed','false');
    document.querySelectorAll('.source-tab').forEach(button => { const active = button.dataset.source === 'all'; button.classList.toggle('active',active); button.setAttribute('aria-pressed',String(active)); });
    renderGroups(); renderSkills();
  }
  async function loadData() {
    try {
      const response = await fetch(document.body.dataset.catalogUrl);
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const data = await response.json();
      state.skills = data.skills;
      $('#statTotal').textContent = formatNumber(data.skills.length);
      $('#statLocal').textContent = formatNumber(data.local_count);
      $('#snapshotDate').textContent = formatDate(data.updated_at);
      $('#favoriteCount').textContent = String(favoriteIds().size);
      renderGroups(); renderSkills();
      if (['#explore', '#how', '#about'].includes(window.location.hash)) {
        requestAnimationFrame(() => document.getElementById(window.location.hash.slice(1))?.scrollIntoView());
      }
    } catch (error) {
      $('#resultCount').textContent = '技能数据暂时无法载入';
      $('#skillGrid').innerHTML = '<div style="padding:40px">请刷新页面重试。</div>';
      $('#loadMore').hidden = true;
      console.error('Failed to load skill catalogue', error);
    }
  }
  function setupReveal() {
    if (!('IntersectionObserver' in window)) { document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible')); return; }
    const observer = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); } }), { threshold: .1, rootMargin: '0px 0px -35px 0px' });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  }
  function setupEvents() {
    $('#searchInput').addEventListener('input', event => { state.search = event.target.value; state.page = 1; renderSkills(); });
    $('#sortSelect').addEventListener('change', event => { state.sort = event.target.value; state.page = 1; renderSkills(); });
    document.querySelectorAll('.source-tab').forEach(button => button.addEventListener('click', () => {
      state.source = button.dataset.source; state.page = 1;
      document.querySelectorAll('.source-tab').forEach(tab => { const active = tab === button; tab.classList.toggle('active', active); tab.setAttribute('aria-pressed', String(active)); });
      renderGroups(); renderSkills();
    }));
    $('#favoritesButton').addEventListener('click', () => { state.favoritesOnly = !state.favoritesOnly; state.page = 1; $('#favoritesButton').classList.toggle('active', state.favoritesOnly); $('#favoritesButton').setAttribute('aria-pressed', String(state.favoritesOnly)); renderSkills(); });
    $('#loadMore').addEventListener('click', () => { state.page += 1; renderSkills(); });
    $('#clearFilters').addEventListener('click', resetFilters);
    $('#emptyReset').addEventListener('click', resetFilters);
    $('#dialogClose').addEventListener('click', () => $('#skillDialog').close());
    $('#skillDialog').addEventListener('click', event => { if (event.target === $('#skillDialog')) $('#skillDialog').close(); });
    $('#dialogFavorite').addEventListener('click', () => { if (state.selected) setFavorite(state.selected.id); });
    $('#copyLink').addEventListener('click', async () => { if (!state.selected) return; try { await navigator.clipboard.writeText(state.selected.repo || state.selected.url); showToast('项目地址已复制'); } catch { showToast('复制失败，请打开源项目手动复制'); } });
    $('#copyCommand').addEventListener('click', async () => { try { await navigator.clipboard.writeText($('#installCommand').textContent); showToast('安装命令已复制'); } catch { showToast('复制失败，请手动复制命令'); } });
    document.addEventListener('keydown', event => { if (event.key === '/' && !/input|textarea/i.test(document.activeElement.tagName) && !$('#skillDialog').open) { event.preventDefault(); $('#searchInput').focus(); document.querySelector('#explore').scrollIntoView({behavior:'smooth'}); } });
    $('#menuButton').addEventListener('click', () => { const open = $('.site-header').classList.toggle('menu-open'); $('#menuButton').setAttribute('aria-expanded', String(open)); $('#menuButton').setAttribute('aria-label', open ? '关闭导航' : '打开导航'); });
    document.querySelectorAll('.main-nav a').forEach(link => link.addEventListener('click', () => { $('.site-header').classList.remove('menu-open'); $('#menuButton').setAttribute('aria-expanded','false'); $('#menuButton').setAttribute('aria-label','打开导航'); }));
  }
  setupEvents(); setupReveal(); loadData();
})();
