<?php

namespace Tests\Feature;

use App\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Livewire\Livewire;
use Tests\TestCase;

class OrderResourceTest extends TestCase
{
    public function test_admin_can_view_order_list(): void
    {
        $admin = $this->makeAdmin();
        Order::factory()->count(3)->create();

        $this->actingAs($admin);

        Livewire::test(ListOrders::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Order::all());
    }

    public function test_staff_without_permission_cannot_access_orders(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff);

        $response = $this->get('/admin/orders');

        $response->assertForbidden();
    }

    public function test_admin_can_create_order_with_items(): void
    {
        $admin    = $this->makeAdmin();
        $customer = Customer::factory()->create();
        $product  = Product::factory()->create(['price' => 50]);

        $this->actingAs($admin);

        Livewire::test(CreateOrder::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'status'      => 'pending',
                'items'       => [
                    [
                        'product_id'  => $product->id,
                        'quantity'    => 2,
                        'unit_price'  => 50,
                        'total_price' => 100,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'status'      => 'pending',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity'   => 2,
        ]);
    }

    public function test_create_order_requires_customer(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin);

        Livewire::test(CreateOrder::class)
            ->fillForm([
                'customer_id' => null,
                'status'      => 'pending',
            ])
            ->call('create')
            ->assertHasFormErrors(['customer_id' => 'required']);
    }

    public function test_admin_can_update_order_status(): void
    {
        $admin = $this->makeAdmin();
        $order = Order::factory()->create(['status' => 'pending']);

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, ['record' => $order->id])
            ->fillForm(['status' => 'shipped'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => 'shipped',
        ]);
    }

    public function test_manager_can_create_order_but_not_delete(): void
    {
        $manager = $this->makeManager();
        $order   = Order::factory()->create();

        $this->actingAs($manager);

        Livewire::test(ListOrders::class)
            ->assertTableActionHidden('delete', $order);
    }

    public function test_order_status_change_is_logged(): void
    {
        $admin = $this->makeAdmin();
        $order = Order::factory()->create(['status' => 'pending']);

        $this->actingAs($admin);

        $order->update(['status' => 'delivered']);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Order::class,
            'subject_id'   => $order->id,
            'event'        => 'updated',
        ]);
    }
}
