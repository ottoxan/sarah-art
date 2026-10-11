<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => '🎓 تيجان وقبعات فاخرة',
                'name_en' => 'Graduation Caps & Headwear',
                'slug' => 'caps',
                'badge' => 'مقتنيات نادرة',
                'image' => '/images/col-signature.jpg',
                'description' => 'أعمال فنية وتيجان تخرج يدوية بتصاميم أصلية ومبتكرة تضفي لمسة من الفخامة العريقة في يوم إنجازك المميز.',
                'suitable_for' => 'عشاق التميز وخريجات الموسم',
                'sort_order' => 1,
            ],
            [
                'name' => '🎨 لوحات كانفس حصرية',
                'name_en' => 'Canvas Paintings',
                'slug' => 'paintings',
                'badge' => 'إصدارات محدودة',
                'image' => '/images/col-limited.jpg',
                'description' => 'لوحات فنية مرسومة ومزخرفة يدوياً بأسلوب شاعري ولمسات مذهبة دافئة تمنح مساحتك الخاصة روحاً ساحرة لا تتكرر.',
                'suitable_for' => 'الهدايا الخاصة ومقتني الفنون',
                'sort_order' => 2,
            ],
            [
                'name' => '✨ طلبات وتفصيل خاص',
                'name_en' => 'Custom Bespoke Commissions',
                'slug' => 'custom',
                'badge' => 'حسب الطلب',
                'image' => '/images/col-custom.jpg',
                'description' => 'أعمال يدوية وتيجان تُصنع خصيصًا بناءً على ذوقك ورؤيتك الشخصية والتفاصيل التي تختارها خطوة بخطوة.',
                'suitable_for' => 'التذكارات والمناسبات الاستثنائية',
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
