<?php

namespace Tests\Feature;

use App\Filament\Resources\CustomerResource\Pages\CreateCustomer;
use App\Filament\Resources\CustomerResource\Pages\EditCustomer;
use App\Filament\Resources\CustomerResource\Pages\ListCustomers;
use App\Models\Customer;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerResourceTest extends TestCase
{
    public function test_admin_can_view_customer_list(): void
    {
        $admin = $this->makeAdmin();
        Customer::factory()->count(3)->create();

        $this->actingAs($admin);

        Livewire::test(ListCustomers::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Customer::all());
    }

    public function test_staff_without_permission_cannot_access_customers(): void
    {
        $staff = $this->makeStaff();

        $this->actingAs($staff);

        $response = $this->get('/admin/customers');

        $response->assertForbidden();
    }

    public function test_admin_can_create_customer(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin);

        Livewire::test(CreateCustomer::class)
            ->fillForm([
                'name'  => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '1234567890',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('customers', [
            'email' => 'john@example.com',
        ]);
    }

    public function test_create_customer_requires_unique_email(): void
    {
        $admin = $this->makeAdmin();
        Customer::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($admin);

        Livewire::test(CreateCustomer::class)
            ->fillForm([
                'name'  => 'Jane Doe',
                'email' => 'taken@example.com',
            ])
            ->call('create')
            ->assertHasFormErrors(['email' => 'unique']);
    }

    public function test_create_customer_requires_valid_email_format(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin);

        Livewire::test(CreateCustomer::class)
            ->fillForm([
                'name'  => 'Jane Doe',
                'email' => 'not-an-email',
            ])
            ->call('create')
            ->assertHasFormErrors(['email' => 'email']);
    }

    public function test_admin_can_update_customer(): void
    {
        $admin    = $this->makeAdmin();
        $customer = Customer::factory()->create(['name' => 'Old Name']);

        $this->actingAs($admin);

        Livewire::test(EditCustomer::class, ['record' => $customer->id])
            ->fillForm(['name' => 'New Name'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('customers', [
            'id'   => $customer->id,
            'name' => 'New Name',
        ]);
    }

    public function test_admin_can_delete_customer(): void
    {
        $admin    = $this->makeAdmin();
        $customer = Customer::factory()->create();

        $this->actingAs($admin);

        Livewire::test(ListCustomers::class)
            ->callTableAction('delete', $customer);

        $this->assertModelMissing($customer);
    }

    public function test_customer_change_is_logged(): void
    {
        $admin    = $this->makeAdmin();
        $customer = Customer::factory()->create(['name' => 'Original']);

        $this->actingAs($admin);

        $customer->update(['name' => 'Changed']);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Customer::class,
            'subject_id'   => $customer->id,
            'event'        => 'updated',
        ]);
    }
}
