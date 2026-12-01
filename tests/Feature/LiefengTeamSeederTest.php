<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\LeadForm;
use App\Models\SiteSetting;
use Database\Seeders\LiefengTeamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiefengTeamSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_content_is_created_and_rerunning_preserves_article_edits(): void
    {
        $this->seed(LiefengTeamSeeder::class);

        $this->assertSame(4, Article::query()->where('slug', 'like', 'liefeng-%')->count());
        $this->assertSame(1, LeadForm::query()->where('slug', 'liefeng-consultation')->count());
        $this->assertSame(1, LeadForm::query()->where('slug', 'liefeng-ai-diagnostic')->count());
        $this->assertSame(
            'geoflow-template-21-enterprise-signature',
            SiteSetting::query()->where('setting_key', 'active_theme')->value('setting_value')
        );

        Article::query()->where('slug', 'liefeng-geo-method')->update(['title' => '团队已编辑的标题']);
        $this->seed(LiefengTeamSeeder::class);

        $this->assertSame(4, Article::query()->where('slug', 'like', 'liefeng-%')->count());
        $this->assertSame(1, LeadForm::query()->where('slug', 'liefeng-consultation')->count());
        $this->assertSame(1, LeadForm::query()->where('slug', 'liefeng-ai-diagnostic')->count());
        $this->assertSame('团队已编辑的标题', Article::query()->where('slug', 'liefeng-geo-method')->value('title'));
    }
}
