<?php

namespace Tests\Feature\Admin;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HeroSlideControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function staffRoles(): array
    {
        return [
            'admin' => [User::ROLE_ADMIN],
            'superadmin' => [User::ROLE_SUPERADMIN],
        ];
    }

    public static function publicPages(): array
    {
        return [
            'home' => ['home', 'home'],
            'about' => ['about', 'about'],
            'services' => ['services', 'services'],
            'volunteering' => ['volunteering', 'volunteering'],
            'campus and impact' => ['impact', 'impact'],
            'news' => ['news', 'news'],
            'contact' => ['contact', 'contact'],
            'donate' => ['donate', 'donate'],
            'staff' => ['staff', 'staff'],
            'privacy' => ['privacy', 'privacy'],
            'safeguarding' => ['safeguarding', 'safeguarding'],
        ];
    }

    #[DataProvider('staffRoles')]
    public function test_staff_dashboard_renders_slide_management(string $role): void
    {
        $staff = User::factory()->create(['role' => $role]);
        $dashboardRoute = $role === User::ROLE_SUPERADMIN
            ? 'superadmin.dashboard'
            : 'admin.dashboard';

        $this->actingAs($staff)
            ->get(route($dashboardRoute))
            ->assertOk()
            ->assertSee('Page hero images')
            ->assertSee(route('admin.hero-slides.store'))
            ->assertSee(route('admin.hero-slides.index', ['page' => 'impact']))
            ->assertSee(route('home'));
    }

    #[DataProvider('staffRoles')]
    public function test_staff_roles_can_upload_homepage_slides(string $role): void
    {
        Storage::fake('public');
        $staff = User::factory()->create(['role' => $role]);

        $this->actingAs($staff)
            ->post(route('admin.hero-slides.store'), [
                'page' => 'about',
                'title' => 'Clinic opening',
                'alt_text' => 'Children entering the clinic',
                'image' => UploadedFile::fake()->image('clinic.jpg'),
                'sort_order' => 3,
            ])
            ->assertRedirect(route('admin.hero-slides.index', ['page' => 'about']))
            ->assertSessionHasNoErrors();

        $slide = HeroSlide::query()->sole();

        $this->assertDatabaseHas('hero_slides', [
            'title' => 'Clinic opening',
            'alt_text' => 'Children entering the clinic',
            'page_key' => 'about',
            'sort_order' => 3,
            'is_active' => true,
        ]);
        Storage::disk('public')->assertExists($slide->image_path);
    }

    public function test_regular_user_cannot_upload_a_homepage_slide(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.hero-slides.store'), [
                'page' => 'home',
                'title' => 'Clinic opening',
                'alt_text' => 'Children entering the clinic',
                'image' => UploadedFile::fake()->image('clinic.jpg'),
                'sort_order' => 0,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('hero_slides', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.hero-slides.index', ['page' => 'home']))
            ->post(route('admin.hero-slides.store'), [
                'page' => 'home',
                'title' => 'Not an image',
                'alt_text' => 'Invalid upload',
                'image' => UploadedFile::fake()->create('document.txt', 1, 'text/plain'),
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.hero-slides.index', ['page' => 'home']))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('hero_slides', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_upload_rejects_unknown_page_keys(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.hero-slides.index'))
            ->post(route('admin.hero-slides.store'), [
                'page' => 'not-a-real-page',
                'title' => 'Unexpected page',
                'alt_text' => 'Invalid page selection',
                'image' => UploadedFile::fake()->image('page.jpg'),
                'sort_order' => 0,
            ])
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasErrors('page');

        $this->assertDatabaseCount('hero_slides', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    #[DataProvider('publicPages')]
    public function test_each_public_page_renders_its_assigned_hero_image(string $pageKey, string $routeName): void
    {
        HeroSlide::create([
            'title' => "Image for {$pageKey}",
            'alt_text' => "A hero image for {$pageKey}",
            'image_path' => "hero-slides/{$pageKey}/image.jpg",
            'page_key' => $pageKey,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->get(route($routeName))
            ->assertOk()
            ->assertSee('hero-slides/'.$pageKey.'/image.jpg');
    }

    public function test_admin_page_selector_lists_only_the_selected_pages_images(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        HeroSlide::create([
            'title' => 'About image',
            'alt_text' => 'Image for about',
            'image_path' => 'hero-slides/about/about.jpg',
            'page_key' => 'about',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        HeroSlide::create([
            'title' => 'Home image',
            'alt_text' => 'Image for home',
            'image_path' => 'hero-slides/home/home.jpg',
            'page_key' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.hero-slides.index', ['page' => 'about']))
            ->assertOk()
            ->assertSee('hero-slides/about/about.jpg')
            ->assertDontSee('hero-slides/home/home.jpg');
    }

    public function test_homepage_only_renders_active_slides(): void
    {
        Storage::fake('public');

        HeroSlide::create([
            'title' => 'Visible slide',
            'alt_text' => 'Visible homepage image',
            'image_path' => 'hero-slides/visible.jpg',
            'page_key' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        HeroSlide::create([
            'title' => 'Second visible slide',
            'alt_text' => 'Second homepage image',
            'image_path' => 'hero-slides/second.jpg',
            'page_key' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        HeroSlide::create([
            'title' => 'Hidden slide',
            'alt_text' => 'Inactive homepage image',
            'image_path' => 'hero-slides/hidden.jpg',
            'page_key' => 'home',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-hero-carousel', false)
            ->assertSee('data-hero-next', false)
            ->assertSee('data-hero-toggle', false)
            ->assertSee('Visible homepage image')
            ->assertSee('Second homepage image')
            ->assertDontSee('Inactive homepage image');
    }

    public function test_about_page_renders_only_its_own_hero_images(): void
    {
        HeroSlide::create([
            'title' => 'About page image',
            'alt_text' => 'About page accessible description',
            'image_path' => 'hero-slides/about/about.jpg',
            'page_key' => 'about',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        HeroSlide::create([
            'title' => 'Homepage image',
            'alt_text' => 'Homepage accessible description',
            'image_path' => 'hero-slides/home/home.jpg',
            'page_key' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('data-hero-carousel', false)
            ->assertSee('hero-slides/about/about.jpg')
            ->assertDontSee('hero-slides/home/home.jpg');
    }

    public function test_deleting_a_slide_removes_its_image_and_database_record(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero-slides/clinic.jpg', 'image content');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $slide = HeroSlide::create([
            'title' => 'Clinic opening',
            'alt_text' => 'Children entering the clinic',
            'image_path' => 'hero-slides/clinic.jpg',
            'page_key' => 'home',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index', ['page' => 'home']));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing('hero-slides/clinic.jpg');
    }
}
