<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guests_cannot_see_the_products_page()
    {
        $this->get('/products')->assertRedirect('/login');
    }

    /** @test */
    public function authenticated_users_can_see_the_products_page()
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/products')->assertOk();
    }

    /** @test */
    public function authenticated_users_can_create_a_product()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Livewire::actingAs($user)
            ->test('livewire.productmanager')
            ->call('create')
            ->assertSet('showModal', true)
            ->test('livewire.productform')
            ->set('name', 'New Amazing Product')
            ->set('description', 'This is a very detailed description.')
            ->set('price', 15000)
            ->set('category_id', $category->id)
            ->call('save')
            ->assertDispatched('product-saved');

        $this->assertDatabaseHas('products', [
            'name' => 'New Amazing Product',
            'price' => 15000,
            'category_id' => $category->id,
        ]);
    }

    /** @test */
    public function authenticated_users_can_update_a_product()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        Livewire::actingAs($user)
            ->test('livewire.productmanager')
            ->call('edit', $product->id)
            ->assertSet('editing.id', $product->id)
            ->assertSet('showModal', true)
            ->test('livewire.productform', ['product' => $product])
            ->set('name', 'Updated Awesome Product')
            ->set('price', 20000)
            ->call('save')
            ->assertDispatched('product-saved');
        
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Awesome Product',
            'price' => 20000,
        ]);
    }

    /** @test */
    public function authenticated_users_can_delete_a_product()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $this->assertDatabaseCount('products', 1);

        Livewire::actingAs($user)
            ->test('livewire.productmanager')
            ->call('delete', $product->id);

        $this->assertDatabaseCount('products', 0);
    }
} 