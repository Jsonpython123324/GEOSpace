<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Site\SiteSettingsBag;
use Illuminate\View\View;

class LiefengPageController extends Controller
{
    private const PAGES = [
        'fde' => [
            'title' => 'FDE 联合实施',
            'description' => '猎风 GEO 的 FDE 联合实施服务：从业务问题、品牌事实和内容工作流出发，把 GEO 方法落到团队日常运营中。',
        ],
        'skills' => [
            'title' => '定制企业 Skills',
            'description' => '猎风 FDE 定制企业 Skills：将企业知识、工作流程、工具权限和审核规则整理为可测试、可维护的 AI 工作能力。',
        ],
        'systems' => [
            'title' => '智能系统与模型',
            'description' => '了解 GEOSpace 如何连接品牌知识、外部模型、内容审核、多渠道分发和可见性复盘。',
        ],
        'solutions' => [
            'title' => '解决方案',
            'description' => '面向企业品牌、专业服务和多站点运营的 GEO 解决方案，以可核实的信息和可复盘的流程为基础。',
        ],
    ];

    public function fde(): View
    {
        return $this->render('fde');
    }

    public function skills(): View
    {
        return $this->render('skills');
    }

    public function atlas(): View
    {
        abort_unless(SiteSettingsBag::get('site_name', '') === '猎风 GEO', 404);

        return view('theme.geoflow-template-21-enterprise-signature.liefeng-skill-atlas');
    }

    public function systems(): View
    {
        return $this->render('systems');
    }

    public function solutions(): View
    {
        return $this->render('solutions');
    }

    private function render(string $page): View
    {
        abort_unless(SiteSettingsBag::get('site_name', '') === '猎风 GEO', 404);

        $details = self::PAGES[$page];

        return view('theme.geoflow-template-21-enterprise-signature.liefeng-offer', [
            'offerPage' => $page,
            'pageTitle' => $details['title'].' - 猎风 GEO',
            'pageDescription' => $details['description'],
            'canonicalUrl' => route('site.liefeng.'.$page),
        ]);
    }
}
