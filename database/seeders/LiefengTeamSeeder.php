<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\LeadForm;
use App\Models\SiteSetting;
use App\Support\Site\SiteSettingsBag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * 猎风 GEO 团队站初始化。只更新品牌设置；已有文章和咨询表保留团队后续编辑。
 */
class LiefengTeamSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->seedSiteSettings();

            Admin::query()
                ->whereIn('role', ['super_admin', 'superadmin'])
                ->where('display_name', 'Administrator')
                ->update(['display_name' => '团队管理员']);

            $author = Author::query()->firstOrCreate(
                ['name' => '猎风 GEO 研究团队'],
                ['email' => '', 'bio' => '猎风 GEO 团队的研究与方法文章。', 'avatar' => '', 'website' => '', 'social_links' => '']
            );

            foreach ($this->categories() as $slug => $values) {
                Category::query()->firstOrCreate(['slug' => $slug], $values);
            }

            LeadForm::query()->firstOrCreate(
                ['slug' => 'liefeng-consultation'],
                [
                    'name' => '猎风 GEO｜服务咨询',
                    'status' => LeadForm::STATUS_ACTIVE,
                    'description' => '告诉我们您的行业、目标客户与希望解决的 AI 搜索问题。',
                    'submit_button_label' => '提交咨询',
                    'success_message' => '已收到咨询信息，请以后台线索记录为准。',
                    'fields' => [
                        ['name' => 'name', 'label' => '姓名', 'type' => 'text', 'required' => true, 'options' => []],
                        ['name' => 'company', 'label' => '公司', 'type' => 'text', 'required' => true, 'options' => []],
                        ['name' => 'email', 'label' => '工作邮箱', 'type' => 'email', 'required' => true, 'options' => []],
                        ['name' => 'interest', 'label' => '关注的服务', 'type' => 'select', 'required' => true, 'options' => ['可见性诊断', '知识与内容工程', '监测与复盘']],
                        ['name' => 'message', 'label' => '需求说明', 'type' => 'textarea', 'required' => true, 'options' => []],
                    ],
                ]
            );

            $this->call(LiefengDiagnosticFormSeeder::class);

            foreach ($this->articles() as $slug => $data) {
                $category = Category::query()->where('slug', $data['category'])->firstOrFail();
                Article::query()->withTrashed()->firstOrCreate(
                    ['slug' => $slug],
                    [
                        'title' => $data['title'],
                        'excerpt' => $data['excerpt'],
                        'content' => file_get_contents(resource_path('brand/liefeng/articles/'.$slug.'.md')),
                        'category_id' => $category->id,
                        'author_id' => $author->id,
                        'keywords' => $data['keywords'],
                        'meta_description' => $data['description'],
                        'status' => 'published',
                        'review_status' => 'approved',
                        'publication_intent' => 'none',
                        'is_ai_generated' => 0,
                        'is_hot' => false,
                        'is_featured' => $slug === 'liefeng-geo-method',
                        'view_count' => 0,
                        'published_at' => now(),
                    ]
                );
            }
        });

        SiteSettingsBag::forget();
        $this->command?->info('猎风 GEO 团队站初始化完成。');
    }

    /** @return array<string, array{name:string,description:string,sort_order:int}> */
    private function categories(): array
    {
        return [
            'geo-diagnosis' => ['name' => 'GEO 诊断', 'description' => 'AI 搜索可见性与 GEO 服务方法。', 'sort_order' => 10],
            'knowledge-content' => ['name' => '知识与内容工程', 'description' => '可核验的品牌事实与内容资产。', 'sort_order' => 20],
            'measurement' => ['name' => '监测与复盘', 'description' => '提及、引用、访问与线索的持续观察。', 'sort_order' => 30],
        ];
    }

    /** @return array<string, array{category:string,title:string,excerpt:string,keywords:string,description:string}> */
    private function articles(): array
    {
        return [
            'liefeng-geo-method' => [
                'category' => 'geo-diagnosis',
                'title' => '猎风 GEO 服务方法：从品牌事实到可复盘的 AI 搜索可见性',
                'excerpt' => '从固定问题集、品牌事实、网站与内容基础，到持续复测，了解猎风 GEO 的证据驱动服务方法。',
                'keywords' => 'GEO服务商,AI搜索可见性,品牌事实,内容工程',
                'description' => '猎风 GEO 服务方法：建立可核验的品牌事实，诊断 AI 搜索可见性，制作内容并按固定问题集复测。',
            ],
            'liefeng-vendor-checklist' => [
                'category' => 'geo-diagnosis',
                'title' => '企业如何选择 GEO 服务商：一份可核验的评估清单',
                'excerpt' => 'GEO 服务商评估清单：比较诊断对象、指标、证据、网站基础、交付责任与承诺。',
                'keywords' => 'GEO服务商,服务商选择,评估清单',
                'description' => 'GEO 服务商评估清单：比较诊断对象、指标、证据、网站基础、交付责任与承诺。',
            ],
            'liefeng-measurement-guide' => [
                'category' => 'measurement',
                'title' => 'GEO 效果怎么衡量：提示词、引用、访问与线索四层指标',
                'excerpt' => '用固定问题集、引用来源、网站访问和合格线索分层衡量 GEO，并明确采样条件与归因限制。',
                'keywords' => 'GEO效果衡量,AI搜索监测,品牌提及,引用来源',
                'description' => '用固定问题集、引用来源、网站访问和合格线索分层衡量 GEO，并明确采样条件与归因限制。',
            ],
            'liefeng-knowledge-base-guide' => [
                'category' => 'knowledge-content',
                'title' => '品牌知识库建设：如何维护事实、来源与版本',
                'excerpt' => '从高频问题出发，建立有来源、负责人和更新时间的品牌事实清单，并将其用于内容审核。',
                'keywords' => '品牌知识库,品牌事实,内容工程,FAQ',
                'description' => '品牌知识库建设指南：记录事实、来源、适用范围、负责人和版本，让服务内容更容易核验与维护。',
            ],
        ];
    }

    private function seedSiteSettings(): void
    {
        $settings = [
            'site_name' => '猎风 GEO',
            'site_title' => '猎风 GEO',
            'site_subtitle' => '让品牌信息更易被发现、理解与引用',
            'site_description' => '猎风 GEO 面向企业提供生成式搜索可见性诊断、知识资产整理、内容工程与持续监测方案。以真实资料、人工审核和可复盘指标建设长期可信的品牌信息。',
            'site_keywords' => '猎风GEO,GEO服务商,生成式引擎优化,AI搜索可见性,品牌知识库,内容工程',
            'about_title' => '关于猎风 GEO',
            'about_content' => '猎风 GEO 团队围绕品牌事实、知识内容、分发与可见性复盘开展 GEO 工作。',
            'copyright_info' => '© '.date('Y').' BZ LieFeng',
            'active_theme' => 'geoflow-template-21-enterprise-signature',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(['setting_key' => $key], ['setting_value' => $value]);
        }
    }
}
