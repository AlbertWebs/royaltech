<?php

namespace Tests\Feature;

use App\Helpers\ActivityLogger;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductImagesTest extends TestCase
{
    public function test_product_images_use_the_title_and_slot_and_only_replaced_slots_change(): void
    {
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32)), 'database.default' => 'images_test',
            'database.connections.images_test' => ['driver' => 'sqlite', 'database' => ':memory:']]);
        DB::statement('CREATE TABLE products (id INTEGER PRIMARY KEY, name, slung, meta, category,
            pro_condition, brand, stock, price_raw, price, content, image_one, image_two, image_three,
            image_four, created_at, updated_at)');
        $this->mock(ActivityLogger::class)->shouldReceive('log');
        $admin = new User();
        $admin->is_admin = 1;
        $this->actingAs($admin);
        $directory = storage_path('framework/testing/images-'.bin2hex(random_bytes(8)));
        $this->app->usePublicPath($directory);
        $upload = fn () => UploadedFile::fake()->createWithContent('camera.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIHWP4z8DwHwAFgAI/ScLttAAAAABJRU5ErkJggg=='
        ));

        try {
            $fields = ['image_one', 'image_two', 'image_three', 'image_four'];
            $data = ['title' => 'HP EliteBook 840 G8'];
            foreach ($fields as $field) {
                $data[$field] = $upload();
            }
            $this->post('/admin/add_Product', $data)->assertSessionHasNoErrors()->assertRedirect();
            $original = DB::table('products')->first();
            foreach ($fields as $index => $field) {
                $this->assertMatchesRegularExpression('/^hp-elitebook-840-g8-[a-z0-9]+-image-'.($index + 1).'\.png$/', $original->$field);
                $this->assertFileExists(public_path('uploads/products/'.$original->$field));
            }

            $this->post('/admin/edit_Product/'.$original->id, [
                'title' => $original->name, 'image_two' => $upload(),
            ])->assertSessionHasNoErrors()->assertRedirect();
            $updated = DB::table('products')->first();
            $this->assertNotSame($original->image_two, $updated->image_two);
            $this->assertStringEndsWith('-image-2.png', $updated->image_two);
            $this->assertFileExists(public_path('uploads/products/'.$updated->image_two));
            foreach (['image_one', 'image_three', 'image_four'] as $field) {
                $this->assertSame($original->$field, $updated->$field);
            }
        } finally {
            File::deleteDirectory($directory);
        }
    }
}
