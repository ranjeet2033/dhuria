<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ClientStory;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomeAndClientStoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_all_products_and_requested_sections_in_order(): void
    {
        Cache::flush();

        $cat = Category::create([
            'name' => 'Ayurvedic Wellness',
            'slug' => 'ayurvedic-wellness',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 12; $i++) {
            Product::create([
                'category_id' => $cat->id,
                'name' => 'Herbal Product ' . $i,
                'slug' => 'herbal-product-' . $i,
                'price' => 1000 + $i,
                'quantity' => 10,
                'is_active' => true,
            ]);
        }

        Testimonial::create([
            'name' => 'Kavita Rao',
            'location' => 'Pune',
            'content' => 'Great pure Ayurvedic formula.',
            'rating' => 5,
            'is_active' => true,
        ]);

        ClientStory::create([
            'type' => 'video',
            'title' => 'Customer Video 1',
            'subtitle' => 'Delhi',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        ClientStory::create([
            'type' => 'photo',
            'title' => 'Customer Photo 1',
            'subtitle' => 'Mumbai',
            'media_path' => 'images/card_shilajit_hd.jpg',
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $html = $response->getContent();

        // Header shows Shop dropdown instead of MadhuCurex
        $this->assertStringContainsString('<span>Shop</span>', $html);

        // All 12 products appear on the homepage
        for ($i = 1; $i <= 12; $i++) {
            $this->assertStringContainsString('Herbal Product ' . $i, $html);
        }

        // Client stories (video, review, photo) appear
        $this->assertStringContainsString('Customer Video 1', $html);
        $this->assertStringContainsString('Kavita Rao', $html);
        $this->assertStringContainsString('Customer Photo 1', $html);

        // Verify exact section order:
        // All Products -> Doctor Portrait -> Benefits of Pure Ayurveda -> Why Choose Dhuria -> Client Videos, Reviews & Photos
        $posProducts = strpos($html, 'All Ayurvedic Products');
        $posDoctor   = strpos($html, 'doctor_team_portrait.jpg');
        $posBenefits = strpos($html, 'Benefits of Pure Ayurveda');
        $posWhy      = strpos($html, 'Why Choose Dhuria?');
        $posProof    = strpos($html, 'Client Videos, Reviews &amp; Photos');

        $this->assertNotFalse($posProducts);
        $this->assertNotFalse($posDoctor);
        $this->assertNotFalse($posBenefits);
        $this->assertNotFalse($posWhy);
        $this->assertNotFalse($posProof);

        $this->assertLessThan($posDoctor, $posProducts);
        $this->assertLessThan($posBenefits, $posDoctor);
        $this->assertLessThan($posWhy, $posBenefits);
        $this->assertLessThan($posProof, $posWhy);
    }

    public function test_admin_can_create_client_video_and_photo_story(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'is_active' => true]);

        $resVideo = $this->actingAs($admin)->post(route('admin.client-stories.store'), [
            'type' => 'video',
            'title' => 'Client Video Test',
            'subtitle' => 'Jaipur',
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'rating' => 5,
            'is_active' => '1',
        ]);

        $resVideo->assertRedirect(route('admin.client-stories.index'));
        $this->assertDatabaseHas('client_stories', [
            'type' => 'video',
            'title' => 'Client Video Test',
        ]);

        $fakeImage = UploadedFile::fake()->image('customer.jpg', 400, 300);
        $resPhoto = $this->actingAs($admin)->post(route('admin.client-stories.store'), [
            'type' => 'photo',
            'title' => 'Client Photo Test',
            'subtitle' => 'Lucknow',
            'media_file' => $fakeImage,
            'rating' => 5,
            'is_active' => '1',
        ]);

        $resPhoto->assertRedirect(route('admin.client-stories.index'));
        $story = ClientStory::where('title', 'Client Photo Test')->first();
        $this->assertNotNull($story);
        $this->assertEquals('photo', $story->type);

        // Clean up uploaded test file
        if ($story->media_path && file_exists(public_path($story->media_path))) {
            @unlink(public_path($story->media_path));
        }
    }
}
