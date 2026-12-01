<?php

namespace Tests\Feature;

use App\Models\LeadSubmission;
use App\Models\SiteSetting;
use App\Support\Site\SiteSettingsBag;
use Database\Seeders\LiefengDiagnosticFormSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiefengDiagnosticFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_form_offer_a_real_ai_brand_diagnostic_application(): void
    {
        $this->activateLiefeng();
        $this->seed(LiefengDiagnosticFormSeeder::class);

        $formUrl = route('site.lead-forms.show', 'liefeng-ai-diagnostic');

        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('id="diagnostic"', false)
            ->assertSee('即刻申请 AI 品牌诊断')
            ->assertSee('团队与实践')
            ->assertSee('href="'.$formUrl.'"', false)
            ->assertDontSee('研究与实践')
            ->assertDontSee('讨论项目');

        $this->get($formUrl)
            ->assertOk()
            ->assertSee('看清品牌在 AI 答案里的位置')
            ->assertSee('希望诊断的品牌')
            ->assertSee('客户会向 AI 提出的第一个问题')
            ->assertSee('最想先看清的情况')
            ->assertSee('提交诊断申请')
            ->assertSee('action="'.route('site.lead-forms.submit', 'liefeng-ai-diagnostic').'"', false);

        $this->get(route('site.sitemap.text'))->assertSee($formUrl);
        $this->get(route('site.llms'))->assertSee($formUrl);
    }

    public function test_diagnostic_request_is_validated_and_saved_as_a_lead(): void
    {
        $this->activateLiefeng();
        $this->seed(LiefengDiagnosticFormSeeder::class);

        $formUrl = route('site.lead-forms.show', 'liefeng-ai-diagnostic');
        $submitUrl = route('site.lead-forms.submit', 'liefeng-ai-diagnostic');

        $this->from($formUrl)->post($submitUrl, [
            'brand_name' => '测试品牌',
            'brand_site' => 'https://example.com',
            'focus' => '品牌是否被提及或推荐',
            'name' => '测试联系人',
            'email' => 'contact@example.com',
        ])->assertRedirect($formUrl)->assertSessionHasErrors(['intent_one']);

        $this->assertSame(0, LeadSubmission::query()->count());

        $this->from($formUrl)->post($submitUrl, [
            'brand_name' => '测试品牌',
            'brand_site' => 'https://example.com',
            'intent_one' => '有哪些适合中型企业的 GEO 服务商？',
            'intent_two' => '品牌知识库应该怎么建设？',
            'focus' => '品牌是否被提及或推荐',
            'name' => '测试联系人',
            'email' => 'contact@example.com',
        ])->assertRedirect($formUrl)->assertSessionHas('message');

        $submission = LeadSubmission::query()->sole();

        $this->assertSame('测试品牌', $submission->payload['brand_name']);
        $this->assertSame('有哪些适合中型企业的 GEO 服务商？', $submission->payload['intent_one']);
        $this->assertSame('contact@example.com', $submission->payload['email']);
    }

    private function activateLiefeng(): void
    {
        SiteSetting::query()->updateOrCreate(['setting_key' => 'site_name'], ['setting_value' => '猎风 GEO']);
        SiteSetting::query()->updateOrCreate(['setting_key' => 'active_theme'], ['setting_value' => 'geoflow-template-21-enterprise-signature']);
        SiteSettingsBag::forget();
    }
}
