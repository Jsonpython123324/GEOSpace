<?php

namespace Database\Seeders;

use App\Models\LeadForm;
use Illuminate\Database\Seeder;

class LiefengDiagnosticFormSeeder extends Seeder
{
    public function run(): void
    {
        LeadForm::query()->firstOrCreate(
            ['slug' => 'liefeng-ai-diagnostic'],
            [
                'name' => '猎风 GEO｜AI 品牌诊断申请',
                'status' => LeadForm::STATUS_ACTIVE,
                'description' => '提供品牌与客户可能提出的问题。团队会核对诊断范围，再回复可执行的下一步。',
                'submit_button_label' => '提交诊断申请',
                'success_message' => '诊断申请已收到。猎风团队会核对信息，并通过您留下的联系方式回复。',
                'fields' => [
                    ['name' => 'brand_name', 'label' => '希望诊断的品牌', 'type' => 'text', 'required' => true, 'options' => []],
                    ['name' => 'brand_site', 'label' => '品牌官网（选填）', 'type' => 'text', 'required' => false, 'options' => []],
                    ['name' => 'intent_one', 'label' => '客户会向 AI 提出的第一个问题', 'type' => 'textarea', 'required' => true, 'options' => []],
                    ['name' => 'intent_two', 'label' => '第二个问题（选填）', 'type' => 'textarea', 'required' => false, 'options' => []],
                    ['name' => 'intent_three', 'label' => '第三个问题（选填）', 'type' => 'textarea', 'required' => false, 'options' => []],
                    ['name' => 'focus', 'label' => '最想先看清的情况', 'type' => 'select', 'required' => true, 'options' => ['品牌是否被提及或推荐', '品牌信息是否准确', '与竞品的回答差异']],
                    ['name' => 'name', 'label' => '联系人姓名', 'type' => 'text', 'required' => true, 'options' => []],
                    ['name' => 'email', 'label' => '工作邮箱', 'type' => 'email', 'required' => true, 'options' => []],
                    ['name' => 'phone', 'label' => '联系电话（选填）', 'type' => 'phone', 'required' => false, 'options' => []],
                ],
            ]
        );
    }
}
