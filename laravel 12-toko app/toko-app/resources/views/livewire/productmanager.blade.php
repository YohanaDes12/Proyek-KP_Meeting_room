<?php

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component {
    use WithPagination;

    public bool $showModal = false;
    public ?Product $editing = null;

    public function with(): array
    {
        return [
            'products' => Product::with('category')->latest()->paginate(5),
        ];
    }

    #[On('product-saved')]
    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editing = null;
    }

    public function create(): void
    {
        $this->editing = null;
        $this->showModal = true;
    }

    public function edit(Product $product): void
    {
        $this->editing = $product;
        $this->showModal = true;
    }

    public function delete(Product $product): void
    {
        $product->delete();

        session()->flash('success', 'Product deleted successfully.');
    }

}; ?>

<x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ __('Products') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-4">
                    <button wire:click="create" class="px-4 py-2 font-bold text-white rounded bg-primary hover:opacity-80">
                        New Product
                    </button>
                </div>

                @if (session('success'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 border border-green-400 rounded-lg" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Name</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($products as $product)
                            <tr wire:key="{{ $product->id }}">
                                <td class="px-6 py-4 whitespace-nowrap">{{ $product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $product->category->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button wire:click="edit({{ $product->id }})" class="px-4 py-2 font-bold text-white rounded bg-secondary hover:opacity-80">Edit</button>
                                    <button wire:click="delete({{ $product->id }})"
                                        onclick="return confirm('Are you sure you want to delete this product?')"
                                        class="px-4 py-2 font-bold text-white bg-red-600 rounded hover:bg-red-700">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center whitespace-nowrap">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-black bg-opacity-50" wire:click.self="closeModal">
            <div class="w-full max-w-lg mx-auto overflow-hidden bg-white rounded-lg shadow-xl">
                <livewire:productform :product="$editing" />
            </div>
        </div>
    @endif
</div>
