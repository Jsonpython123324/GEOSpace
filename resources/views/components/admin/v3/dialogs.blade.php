@props(['admin', 'siteUrl'])
@php
    $isSuperAdmin = $admin->canManageProtectedWorkflows();
    $accountName = trim((string) $admin->name) ?: (string) $admin->username;
    $accountInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($accountName, 0, 1));
    $teamQrAvailable = is_file(public_path('assets/liefeng/team-admin-qr.png'));
@endphp
<div class="gf-modal-backdrop" data-gf-modal="account" hidden>
    <section class="gf-modal" role="dialog" aria-modal="true" aria-labelledby="gf-account-title">
        <header class="gf-modal__header"><div><h2 id="gf-account-title">{{ __('admin.account.page_title') }}</h2><p>{{ __('admin.account.dialog_subtitle') }}</p></div><button class="gf-icon-button" type="button" data-dialog-close aria-label="{{ __('admin.ui_v3.close_dialog') }}"><i data-lucide="x"></i></button></header>
        <div class="gf-modal__body">
            <div class="gf-account-summary"><span class="gf-account-avatar gf-account-avatar--large">{{ $accountInitial }}</span><div><strong>{{ $accountName }}</strong><span>{{ $admin->username }}</span></div></div>
            <dl class="gf-facts">
                <div><dt>{{ __('admin.account.role') }}</dt><dd>{{ $isSuperAdmin ? __('admin.header.super_admin') : __('admin.header.admin') }}</dd></div>
                <div><dt>{{ __('admin.account.status') }}</dt><dd>{{ __('admin.account.status_active') }}</dd></div>
                <div><dt>{{ __('admin.account.last_login') }}</dt><dd>{{ $admin->last_login?->format('Y-m-d H:i') ?: __('admin.account.never') }}</dd></div>
            </dl>
        </div>
        <footer class="gf-modal__footer"><span>{{ __('admin.account.security_hint') }}</span><a class="gf-button gf-button--primary" href="{{ \App\Support\AdminWeb::routePath('admin.account.show') }}">{{ __('admin.account.manage') }}</a></footer>
    </section>
</div>
<div class="gf-modal-backdrop" data-gf-modal="qr" hidden>
    <section class="gf-modal gf-modal--community" role="dialog" aria-modal="true" aria-labelledby="gf-qr-title" aria-describedby="gf-qr-subtitle">
        <header class="gf-modal__header">
            <div>
                <span class="gf-modal__eyebrow">猎风 GEO 团队</span>
                <h2 id="gf-qr-title">联系团队管理员</h2>
                <p id="gf-qr-subtitle">{{ $teamQrAvailable ? '使用团队微信二维码联系' : '团队微信二维码待上传，可先使用服务咨询表联系' }}</p>
            </div>
            <button class="gf-icon-button" type="button" data-dialog-close aria-label="{{ __('admin.ui_v3.close_dialog') }}"><i data-lucide="x"></i></button>
        </header>
        <div class="gf-modal__body gf-community-dialog">
            <figure class="gf-community-dialog__qr">
                <div class="gf-community-dialog__qr-frame">
                    @if($teamQrAvailable)
                        <img src="{{ asset('assets/liefeng/team-admin-qr.png') }}" width="420" height="420" alt="猎风 GEO 团队管理员微信二维码">
                    @else
                        <div class="flex min-h-[240px] flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-6 text-center text-gray-500"><i data-lucide="qr-code" aria-hidden="true"></i><strong class="text-gray-800">团队二维码待上传</strong><span class="text-xs">上传后将在此处显示</span></div>
                    @endif
                </div>
                <figcaption><i data-lucide="scan-line" aria-hidden="true"></i>团队管理员微信</figcaption>
            </figure>
            <div class="gf-community-dialog__content">
                <div class="gf-community-dialog__intro">
                    <span>团队管理员</span>
                    <h3>猎风 GEO 项目与动态</h3>
                    <p>查看团队服务、内部项目与最新内容；如需沟通，可先通过咨询表提交需求。</p>
                </div>
                <nav class="gf-community-links" aria-label="猎风 GEO 项目与动态">
                    <p>团队入口</p>
                    <a href="{{ route('site.home').'#projects' }}">
                        <span class="gf-community-links__icon"><i data-lucide="briefcase-business" aria-hidden="true"></i></span>
                        <span><strong>团队项目</strong><small>查看当前内部建设与方法验证</small></span>
                        <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('site.home').'#updates' }}">
                        <span class="gf-community-links__icon"><i data-lucide="newspaper" aria-hidden="true"></i></span>
                        <span><strong>团队动态</strong><small>阅读最新方法与实践文章</small></span>
                        <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('site.lead-forms.show', 'liefeng-consultation') }}">
                        <span class="gf-community-links__icon"><i data-lucide="message-square" aria-hidden="true"></i></span>
                        <span><strong>服务咨询</strong><small>向团队管理员提交需求</small></span>
                        <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                    </a>
                </nav>
            </div>
        </div>
        <footer class="gf-modal__footer gf-community-dialog__footer"><span><i data-lucide="message-circle-heart" aria-hidden="true"></i>团队二维码可稍后补充</span><button class="gf-button" type="button" data-dialog-close>{{ __('admin.ui_v3.close_dialog') }}</button></footer>
    </section>
</div>
<div class="gf-modal-backdrop" data-gf-modal="quick-settings" hidden>
    <section class="gf-modal" role="dialog" aria-modal="true" aria-labelledby="gf-settings-title">
        <header class="gf-modal__header"><div><h2 id="gf-settings-title">{{ __('admin.ui_v3.quick_settings') }}</h2><p>{{ __('admin.ui_v3.quick_settings_subtitle') }}</p></div><button class="gf-icon-button" type="button" data-dialog-close aria-label="{{ __('admin.ui_v3.close_dialog') }}"><i data-lucide="x"></i></button></header>
        <div class="gf-modal__body"><div class="gf-shortcut-list">
            <a href="{{ \App\Support\AdminWeb::routePath('admin.site-settings.index') }}"><i data-lucide="settings"></i><span><strong>{{ __('admin.nav.site_settings') }}</strong><small>{{ __('admin.ui_v3.site_settings_hint') }}</small></span><i data-lucide="chevron-right"></i></a>
            <a href="{{ \App\Support\AdminWeb::routePath('admin.account.show') }}"><i data-lucide="user-round-cog"></i><span><strong>{{ __('admin.account.page_title') }}</strong><small>{{ __('admin.ui_v3.account_settings_hint') }}</small></span><i data-lucide="chevron-right"></i></a>
            @if ($isSuperAdmin)
                <a href="{{ \App\Support\AdminWeb::routePath('admin.admin-users.index') }}"><i data-lucide="users"></i><span><strong>{{ __('admin.nav.admin_users') }}</strong><small>{{ __('admin.ui_v3.user_settings_hint') }}</small></span><i data-lucide="chevron-right"></i></a>
                <a href="{{ \App\Support\AdminWeb::routePath('admin.admin-activity-logs') }}"><i data-lucide="clipboard-list"></i><span><strong>{{ __('admin.nav.activity_logs') }}</strong><small>{{ __('admin.ui_v3.audit_settings_hint') }}</small></span><i data-lucide="chevron-right"></i></a>
            @endif
        </div></div>
        <footer class="gf-modal__footer"><span>{{ __('admin.ui_v3.permission_hint') }}</span><button class="gf-button" type="button" data-dialog-close>{{ __('admin.ui_v3.close_dialog') }}</button></footer>
    </section>
</div>
