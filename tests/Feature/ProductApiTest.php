<?php

namespace Tests\Feature;

use App\Enums\ProductTypeEnum;
use App\Jobs\ProcessProductImportJob;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products()
    {
        Product::create([
            'id' => 4450,
            'type' => ProductTypeEnum::SMARTPHONE,
            'brand' => 'TestBrand',
            'model' => 'TestModel',
            'capacity' => '128GB',
            'quantity' => 10,
        ]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Products retrieved successfully',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'type',
                        'brand',
                        'model',
                        'capacity',
                        'quantity',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'pagination' => [
                    'current_page',
                    'last_page',
                    'total_record',
                    'page_size',
                    'has_more_page',
                ],
            ]);
    }

    public function test_can_create_product_with_first_or_create_and_enum()
    {
        Product::firstOrCreate(
            ['id' => 4450],
            [
                'type' => ProductTypeEnum::SMARTPHONE,
                'brand' => 'TestBrand',
                'model' => 'TestModel',
                'capacity' => '128GB',
                'quantity' => 10,
            ]
        );

        $this->assertDatabaseHas('products', ['id' => 4450]);
    }

    public function test_can_filter_products_by_id()
    {
        Product::create([
            'id' => 4450,
            'type' => ProductTypeEnum::SMARTPHONE,
            'brand' => 'TestBrand',
            'model' => 'TestModel',
            'capacity' => '128GB',
            'quantity' => 10,
        ]);

        Product::create([
            'id' => 4768,
            'type' => ProductTypeEnum::LAPTOP,
            'brand' => 'OtherBrand',
            'model' => 'OtherModel',
            'capacity' => '16GB',
            'quantity' => 5,
        ]);

        $response = $this->getJson('/api/v1/products?product_id=4450');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Products retrieved successfully',
            ])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', '4450');
    }

    public function test_can_search_products()
    {
        Product::create([
            'id' => 9991,
            'type' => ProductTypeEnum::SMARTPHONE,
            'brand' => 'SearchBrand',
            'model' => 'SearchModel',
            'capacity' => '256GB',
            'quantity' => 10,
        ]);

        Product::create([
            'id' => 9992,
            'type' => ProductTypeEnum::LAPTOP,
            'brand' => 'OtherBrand',
            'model' => 'OtherModel',
            'capacity' => '512GB',
            'quantity' => 5,
        ]);

        // Search by Brand
        $this->getJson('/api/v1/products?search=SearchBrand')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', '9991');

        // Search by Model
        $this->getJson('/api/v1/products?search=SearchModel')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', '9991');

        // Search by Capacity
        $this->getJson('/api/v1/products?search=256GB')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', '9991');
    }

    public function test_upload_Endpoint_dispatches_job()
    {
        Queue::fake();

        $path = base_path('tests/Fixtures/products.xlsx');
        $file = new UploadedFile($path, 'products.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $response = $this->postJson('/api/v1/products/upload', [
            'file' => $file,
        ]);

        if ($response->status() !== 202) {
            $response->dump();
        }

        $response->assertStatus(202)
            ->assertJson([
                'status' => 'success',
                'message' => 'File uploaded successfully. Processing in background.',
            ]);

        Queue::assertPushed(ProcessProductImportJob::class);
    }
}
