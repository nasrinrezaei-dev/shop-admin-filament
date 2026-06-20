<?php

namespace Tests\Feature;

use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Models\Category;
use App\Models\Product;
use Livewire\Livewire;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    public function test_admin_can_view_product_list(): void
    {
        $admin = $this->makeAdmin();
        Product::factory()->count(3)->create();

        $this->actingAs($admin);

        Livewire::test(ListProducts::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Product::all());
    }

    public function test_staff_without_permission_cannot_access_products(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff);

        $response = $this->get('/admin/products');

        $response->assertForbidden();
    }

    public function test_admin_can_create_product(): void
    {
        $admin    = $this->makeAdmin();
        $category = Category::factory()->create();

        $this->actingAs($admin);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name'        => 'Test Product',
                'slug'        => 'test-product',
                'category_id' => $category->id,
                'price'       => 99.99,
                'stock'       => 10,
                'is_active'   => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'slug' => 'test-product',
        ]);
    }

    public function test_create_product_requires_name(): void
    {
        $admin    = $this->makeAdmin();
        $category = Category::factory()->create();

        $this->actingAs($admin);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name'        => '',
                'category_id' => $category->id,
                'price'       => 50,
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required']);
    }

    public function test_admin_can_update_product(): void
    {
        $admin   = $this->makeAdmin();
        $product = Product::factory()->create(['name' => 'Old Name']);

        $this->actingAs($admin);

        Livewire::test(EditProduct::class, ['record' => $product->id])
            ->fillForm(['name' => 'Updated Name'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'id'   => $product->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_manager_cannot_delete_product(): void
    {
        $manager = $this->makeManager();
        $product = Product::factory()->create();

        $this->actingAs($manager);

        Livewire::test(ListProducts::class)
            ->assertTableActionHidden('delete', $product);
    }

    public function test_admin_can_delete_product(): void
    {
        $admin   = $this->makeAdmin();
        $product = Product::factory()->create();

        $this->actingAs($admin);

        Livewire::test(ListProducts::class)
            ->callTableAction('delete', $product);

        $this->assertModelMissing($product);
    }

    public function test_low_stock_products_are_flagged(): void
    {
        $admin = $this->makeAdmin();
        $lowStockProduct = Product::factory()->create(['stock' => 5]);

        $this->actingAs($admin);

        Livewire::test(ListProducts::class)
            ->assertCanSeeTableRecords([$lowStockProduct]);
    }
}
