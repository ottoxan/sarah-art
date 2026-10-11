<?php

use App\Models\Artwork;
use App\Models\Category;
use App\Models\User;

test('home page displays active artworks and categories from the database', function () {
    $category = Category::factory()->create([
        'name' => 'اختبار التيجان الفاخرة',
        'name_en' => 'Luxury Test Caps',
        'slug' => 'test-caps',
        'badge' => 'إصدار استثنائي',
        'description' => 'وصف اختباري حصري لمجموعة التيجان الفاخرة',
        'suitable_for' => 'الخريجات المميزات',
    ]);

    $artwork = Artwork::factory()->create([
        'category_id' => $category->id,
        'name' => 'قطعة اختبارية مميزة',
        'price' => 299.00,
        'is_active' => true,
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('قطعة اختبارية مميزة');
    $response->assertSee('اختبار التيجان الفاخرة');
    $response->assertSee('إصدار استثنائي');
    $response->assertSee('وصف اختباري حصري لمجموعة التيجان الفاخرة');
    $response->assertSee('الخريجات المميزات');
});

test('filament login page is accessible', function () {
    $response = $this->get('/admin/login');

    $response->assertStatus(200);
});

test('authenticated admin can access filament dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin');

    $response->assertStatus(200);
});

test('authenticated admin can access artworks resource', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin/artworks');

    $response->assertStatus(200);
});

test('authenticated admin can access categories resource', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin/categories');

    $response->assertStatus(200);
});
