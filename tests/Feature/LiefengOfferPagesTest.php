<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Support\Site\SiteSettingsBag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiefengOfferPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_branded_site_groups_navigation_and_explains_distinct_services(): void
    {
        $this->activateLiefeng();

        $homepage = $this->get(route('site.home'))->assertOk();

        $homepage
            ->assertSee('id="capabilities"', false)
            ->assertSee('data-lf-atlas-search', false)
            ->assertSee('找到下一项')
            ->assertSee('打开 Skill Atlas')
            ->assertSee('liefeng-studio.css', false)
            ->assertSee('data-lf-nav-group', false)
            ->assertSee('服务与方案')
            ->assertSee('团队与实践')
            ->assertSee('GEOSpace')
            ->assertSee('你现在卡在')
            ->assertSee('三种合作方式')
            ->assertSee('lf-service-ledger', false)
            ->assertSee('定制企业 Skills')
            ->assertSee('企业 Skills 定制')
            ->assertSee('href="'.route('site.liefeng.atlas').'#explore"', false)
            ->assertSee('href="'.route('site.liefeng.atlas').'#how"', false)
            ->assertSee('href="'.route('site.liefeng.atlas').'#about"', false)
            ->assertSee('href="'.route('site.liefeng.skills').'"', false)
            ->assertSee('href="'.route('site.home').'#capabilities"', false);

        foreach (['fde', 'systems', 'solutions'] as $page) {
            $homepage->assertSee('href="'.route('site.liefeng.'.$page).'"', false);
        }

        $this->get(route('site.liefeng.fde'))
            ->assertOk()
            ->assertSee('FDE 联合实施 - 猎风 GEO')
            ->assertSee('适合这样的团队')
            ->assertSee('一起定义问题，一起交付流程')
            ->assertSee('目标问题与可见性基线')
            ->assertSee('把企业方法，变成 AI 可调用的 Skills。')
            ->assertSee('href="'.route('site.liefeng.skills').'"', false);

        $this->get(route('site.liefeng.skills'))
            ->assertOk()
            ->assertSee('定制企业 Skills - 猎风 GEO')
            ->assertSee('让 AI 按企业方法，')
            ->assertSee('先从三个具体场景开始。')
            ->assertSee('谈谈你的业务任务，')
            ->assertSee('任务清单与适用边界')
            ->assertSee('先看开源技能，再设计企业专属能力。')
            ->assertSee('不会自动改变公开大模型的训练内容');

        $this->get(route('site.liefeng.systems'))
            ->assertOk()
            ->assertSee('智能系统与模型 - 猎风 GEO')
            ->assertSee('Embedding 模型用于语义检索')
            ->assertSee('模型能力取决于实际接入的服务和权限');

        $this->get(route('site.liefeng.solutions'))
            ->assertOk()
            ->assertSee('解决方案 - 猎风 GEO')
            ->assertSee('企业品牌表达')
            ->assertSee('多站点内容运营');

        $this->get(route('site.about'))
            ->assertOk()
            ->assertSee('一条好答案，')
            ->assertSee('一条内容，先过三个问题。')
            ->assertSee('我们先在自己的项目里实践。');

        foreach (['/fde', '/fde/enterprise-skills', '/fde/enterprise-skills/atlas', '/intelligent-systems', '/solutions'] as $path) {
            $this->get(route('site.sitemap.text'))->assertSee($path);
            $this->get(route('site.llms'))->assertSee($path);
            $this->get(route('site.sitemap'))->assertSee($path);
        }

        $this->get(route('site.liefeng.sitemap'))->assertOk()->assertSee('/fde');
    }

    public function test_skill_atlas_is_available_as_a_complete_first_party_page(): void
    {
        $this->activateLiefeng();

        $this->get(route('site.liefeng.atlas'))
            ->assertOk()
            ->assertSee('探索技能 · Skill Atlas · 猎风 GEO')
            ->assertSee('id="explore"', false)
            ->assertSee('id="how"', false)
            ->assertSee('id="about"', false)
            ->assertSee('id="skillDialog"', false)
            ->assertSee('data-catalog-url="'.asset('assets/liefeng/skill-atlas/skills.json').'"', false)
            ->assertSee('anbeime/skill')
            ->assertSee('CC BY-NC 4.0');

        $catalog = json_decode(file_get_contents(public_path('assets/liefeng/skill-atlas/skills.json')), true);

        $this->assertCount(354, $catalog['skills']);
        $this->assertSame('CC BY-NC 4.0', $catalog['source_license']);
    }

    public function test_service_pages_are_not_exposed_for_other_site_names(): void
    {
        $this->get(route('site.home'))->assertOk()->assertDontSee('data-lf-atlas-search', false);
        $this->get(route('site.liefeng.fde'))->assertNotFound();
        $this->get(route('site.liefeng.skills'))->assertNotFound();
        $this->get(route('site.liefeng.atlas'))->assertNotFound();
        $this->get(route('site.liefeng.systems'))->assertNotFound();
        $this->get(route('site.liefeng.solutions'))->assertNotFound();
        $this->get(route('site.liefeng.sitemap'))->assertNotFound();
    }

    private function activateLiefeng(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['setting_key' => 'site_name'],
            ['setting_value' => '猎风 GEO'],
        );
        SiteSetting::query()->updateOrCreate(
            ['setting_key' => 'active_theme'],
            ['setting_value' => 'geoflow-template-21-enterprise-signature'],
        );
        SiteSettingsBag::forget();
    }
}
