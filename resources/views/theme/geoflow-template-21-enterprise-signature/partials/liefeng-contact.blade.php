<section class="lf-section lf-contact" id="contact">
    <div class="ent-shell lf-contact__grid">
        <div>
            <span class="lf-kicker">LET'S TALK</span>
            @if(($offerPage ?? null) === 'skills')
                <h2>谈谈你的业务任务，<br>以及 AI 如何参与。</h2>
                <p>告诉我们希望 AI 协助的任务、现有知识材料和使用环境。请在咨询表中注明“企业 Skills”，团队会从一个可验证的场景开始讨论。</p>
            @else
                <h2>谈谈你的品牌，<br>以及 AI 如何理解它。</h2>
                <p>你可以先说明业务领域、目标客户和最想被回答的几个问题。我们会从品牌事实和可执行的内容路径开始讨论。</p>
            @endif
            <a class="lf-button lf-button--solid" href="{{ route('site.lead-forms.show', 'liefeng-consultation') }}">填写服务咨询表 <i data-lucide="arrow-up-right" aria-hidden="true"></i></a>
        </div>
        <div class="lf-contact__card">
            @if(is_file(public_path('assets/liefeng/team-admin-qr.png')))
                <div class="lf-contact__team-qr"><img src="{{ asset('assets/liefeng/team-admin-qr.png') }}" alt="猎风 GEO 团队管理员微信二维码" width="420" height="420"></div>
                <div><strong>团队管理员</strong><p>使用微信扫码联系，备注“猎风 GEO”。</p></div>
            @else
                <div class="lf-contact__placeholder"><i data-lucide="qr-code" aria-hidden="true"></i><strong>团队微信二维码待上传</strong><span>目前可通过服务咨询表联系团队管理员。</span></div>
            @endif
        </div>
    </div>
</section>
