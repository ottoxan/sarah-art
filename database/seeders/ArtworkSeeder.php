<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArtworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $capsCategory = Category::where('slug', 'caps')->first();
        $paintingsCategory = Category::where('slug', 'paintings')->first();
        $customCategory = Category::where('slug', 'custom')->first();

        $artworks = [
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · غزال وذهب',
                'name_en' => 'Fawn & Gold Cap',
                'price' => 350.00,
                'image' => '/images/art-gazelle.jpg',
                'desc' => 'رسم يدوي متقن لغزال أنيق مع قرون مزدانة بالأزهار وورق الذهب اللامع، يُجسد النبل والجمال في يوم التخرج.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · بيونيا بيضاء',
                'name_en' => 'White Peony Cap',
                'price' => 320.00,
                'image' => '/images/art-peony.jpg',
                'desc' => 'بيونيا بيضاء ناعمة بأوراق البابونج وسيقان خضراء رقيقة على خلفية داكنة فاخرة، مع إمكانية كتابة الاسم بالذهب.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · زنابق وردية',
                'name_en' => 'Pink Lilies Cap',
                'price' => 340.00,
                'image' => '/images/art-lilies.jpg',
                'desc' => 'زنابق وردية متدرجة بقلوب عنابية دافئة ونوتات موسيقية مذهّبة تعزف فرحة الإنجاز والتخرج.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · إطار زهري',
                'name_en' => 'Floral Border Cap',
                'price' => 330.00,
                'image' => '/images/art-frame.jpg',
                'desc' => 'إطار زهري ساحر من زهور التيوليب الدافئة مع فراشات رقيقة ولمسات لؤلؤية تحيط باسم الخريجة.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · مجرة الجنية',
                'name_en' => 'Galaxy Fairy Cap',
                'price' => 360.00,
                'image' => '/images/art-fairy.jpg',
                'desc' => 'لوحة مجرية عميقة بأجنحة جنية رقيقة ونجوم مرصعة بأحجار كريمة براقة للمناسبات الحالمة.',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · زهرة زرقاء',
                'name_en' => 'Blue Flower Cap',
                'price' => 325.00,
                'image' => '/images/art-blue-flower.jpg',
                'desc' => 'زهرة سحرية بدرجات الأزرق الملكي والفيروزي، بظلال عميقة ولمسات بيضاء ناصعة تجذب الأنظار.',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'category_id' => $capsCategory?->id,
                'name' => 'تاج التخرج · مجرة رفانة',
                'name_en' => 'Galaxy Rofana Cap',
                'price' => 345.00,
                'image' => '/images/art-galaxy.jpg',
                'desc' => 'ألوان الكون الأرجوانية والزرقاء ببريق ذهبي ملكي، تصميم ملكي فخم لا يُنسى.',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'category_id' => $paintingsCategory?->id,
                'name' => 'بورتريه القطة البيضاء',
                'name_en' => 'White Cat Portrait',
                'price' => 280.00,
                'image' => '/images/art-cat.jpg',
                'desc' => 'بورتريه فني مرسوم يدويًا لقطة بيضاء بعيون خضراء زمردية ساحرة، هدية فنية مبهجة للديكور.',
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'category_id' => $customCategory?->id,
                'name' => 'طلب فني مخصّص بالكامل',
                'name_en' => 'Bespoke Custom Art',
                'price' => 400.00,
                'image' => '/images/art-custom-request.jpg',
                'desc' => 'قطعة فنية فريدة تُنفذ خصيصًا بفكرتك وألوانك ومناسبتك — تيجان، لوحات، أو هدايا استثنائية.',
                'is_active' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($artworks as $item) {
            if ($item['category_id']) {
                Artwork::updateOrCreate(['name' => $item['name']], $item);
            }
        }
    }
}
