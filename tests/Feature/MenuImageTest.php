<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MenuImageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @var array<int, string>
     */
    private array $temporaryImages = [];

    protected function tearDown(): void
    {
        foreach ($this->temporaryImages as $path) {
            File::delete($path);
        }

        parent::tearDown();
    }

    private function createImageFile(string $fileName): void
    {
        $path = public_path('images/menu/'.$fileName);

        File::ensureDirectoryExists(dirname($path));
        File::put($path, 'placeholder');

        $this->temporaryImages[] = $path;
    }

    public function test_image_url_encodes_file_name_when_file_exists(): void
    {
        $fileName = 'testing image & co.png';
        $this->createImageFile($fileName);

        $menu = new Menu(['image' => $fileName]);

        $this->assertSame(
            asset('images/menu/testing%20image%20%26%20co.png'),
            $menu->image_url
        );
    }

    public function test_image_url_falls_back_when_image_is_null_or_missing(): void
    {
        $this->assertSame(
            asset('images/no-image.png'),
            (new Menu(['image' => null]))->image_url
        );

        $this->assertSame(
            asset('images/no-image.png'),
            (new Menu(['image' => 'file-tidak-ada.jpg']))->image_url
        );
    }

    public function test_owner_can_create_and_update_menu_with_uploaded_image(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $category = Category::query()->create([
            'name' => 'Tea',
            'slug' => 'tea',
        ]);

        $response = $this->actingAs($owner)->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Thai Tea',
            'description' => 'Teh manis dengan susu.',
            'price' => 18000,
            'stock' => 10,
            'is_available' => '1',
            'image' => UploadedFile::fake()->image('Thai tea.jpg', 600, 600),
        ]);

        $response->assertRedirect(route('admin.menus.index'));

        $menu = Menu::query()->firstOrFail();
        $this->assertMatchesRegularExpression('/^thai_tea_\d+\.jpg$/', $menu->image);

        $firstImagePath = public_path('images/menu/'.$menu->image);
        $this->assertFileExists($firstImagePath);

        $response = $this->actingAs($owner)->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Thai Tea Premium',
            'description' => 'Teh manis dengan susu.',
            'price' => 20000,
            'stock' => 8,
            'is_available' => '1',
            'image' => UploadedFile::fake()->image('foto baru.png', 600, 600),
        ]);

        $response->assertRedirect(route('admin.menus.index'));

        $menu->refresh();
        $secondImagePath = public_path('images/menu/'.$menu->image);

        $this->assertMatchesRegularExpression('/^foto_baru_\d+\.png$/', $menu->image);
        $this->assertFileDoesNotExist($firstImagePath);
        $this->assertFileExists($secondImagePath);

        File::delete($secondImagePath);
    }

    public function test_owner_menu_pages_render_menu_photos(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $category = Category::query()->create([
            'name' => 'Coffee',
            'slug' => 'coffee-based',
        ]);

        $fileName = 'test-menu-'.uniqid().'.jpg';
        $this->createImageFile($fileName);

        Menu::query()->create([
            'category_id' => $category->id,
            'name' => 'Americano',
            'price' => 17000,
            'image' => $fileName,
            'stock' => 10,
            'is_available' => true,
        ]);

        $menu = Menu::query()->firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.menus.index'))
            ->assertOk()
            ->assertSee('Americano')
            ->assertSee(asset('images/menu/'.$fileName));

        $this->actingAs($owner)
            ->get(route('admin.menus.create'))
            ->assertOk()
            ->assertSee(asset('images/no-image.png'));

        $this->actingAs($owner)
            ->get(route('admin.menus.edit', $menu))
            ->assertOk()
            ->assertSee(asset('images/menu/'.$fileName))
            ->assertSee('File saat ini');
    }

    public function test_stock_menu_and_qris_pages_render_database_images(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $category = Category::query()->create([
            'name' => 'Coffee',
            'slug' => 'coffee-based',
        ]);

        $fileName = 'test-menu-'.uniqid().'.jpg';
        $this->createImageFile($fileName);

        Menu::query()->create([
            'category_id' => $category->id,
            'name' => 'Americano',
            'price' => 17000,
            'image' => $fileName,
            'stock' => 0,
            'is_available' => true,
        ]);

        $this->get(route('qris-instan'))
            ->assertOk()
            ->assertSee('Americano')
            ->assertSee(asset('images/menu/'.$fileName))
            ->assertSee('Habis');

        $this->actingAs($owner)
            ->get(route('stok-menu'))
            ->assertOk()
            ->assertSee('Americano')
            ->assertSee(asset('images/menu/'.$fileName));
    }
}
