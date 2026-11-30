<footer class="ent-footer">
    @if($siteName === '猎风 GEO')
    <div class="ent-shell lf-footer">
        <div class="lf-footer__intro">
            <strong>猎风 GEO</strong>
            <p>围绕可被核实的品牌信息，建设更容易被 AI 发现、理解与引用的内容资产。</p>
        </div>
        <div class="lf-footer__links">
            <a href="{{ route('site.home').'#services' }}">服务方法</a>
            <a href="{{ route('site.home').'#capabilities' }}">能力图谱</a>
            <a href="{{ route('site.liefeng.fde') }}">FDE 联合实施</a>
            <a href="{{ route('site.liefeng.skills') }}">定制企业 Skills</a>
            <a href="{{ route('site.liefeng.systems') }}">智能系统与模型</a>
            <a href="{{ route('site.liefeng.solutions') }}">解决方案</a>
            <a href="{{ route('site.home').'#projects' }}">团队项目</a>
            <a href="{{ route('site.home').'#updates' }}">团队动态</a>
            <a href="{{ route('site.about') }}">关于我们</a>
            <a href="{{ route('site.home').'#contact' }}">联系团队</a>
        </div>
        @include('site.partials.friend-links')
        <div class="lf-footer__bottom">
            <span>© {{ date('Y') }} BZ LieFeng · 猎风 GEO @include('site.partials.footer-filing')</span>
            <span>由 GEOSpace 提供内容支持</span>
        </div>
    </div>
    @else
    <div class="ent-shell">
        <div class="ent-footer__grid">
            <div>
                <span class="ent-footer__label">Platform</span>
                <a href="{{ route('site.home').'#platform' }}">平台能力</a>
                <a href="{{ route('site.home').'#ecosystem' }}">开源架构</a>
                <a href="{{ route('site.home').'#solutions' }}">行业方案</a>
            </div>
            <div>
                <span class="ent-footer__label">Resources</span>
                <a href="{{ route('site.about') }}">关于 GEOFlow</a>
                @foreach($navCategories->take(3) as $categoryItem)
                    <a href="{{ route('site.category', $categoryItem->slug) }}">{{ $categoryItem->name }}</a>
                @endforeach
            </div>
            <div>
                <span class="ent-footer__label">Open Source</span>
                <a href="https://github.com/yaojingang/GEOFlow" target="_blank" rel="noopener noreferrer">GitHub</a>
                <a href="https://github.com/yaojingang/GEOFlow/issues" target="_blank" rel="noopener noreferrer">Issues</a>
                <a href="https://github.com/yaojingang/GEOFlow/releases" target="_blank" rel="noopener noreferrer">Releases</a>
            </div>
            <div>
                <span class="ent-footer__label">Enterprise</span>
                <a href="{{ route('site.home').'#contact' }}">联系团队</a>
                <a href="{{ route('site.home').'#case-study' }}">客户案例</a>
                <span class="ent-footer__demo">以上企业信息用于模板演示</span>
            </div>
        </div>

        @include('site.partials.friend-links')
        <div class="ent-footer__bottom">
            <div>
                {{ $footerCopyright !== '' ? $footerCopyright : '© '.date('Y').' '.$siteName.'. All rights reserved.' }}
                @include('site.partials.footer-filing')
            </div>
            <span>Built with GEOFlow · Enterprise Signature 21</span>
        </div>
    </div>
    @endif
</footer>
