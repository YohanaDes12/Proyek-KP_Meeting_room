<?php

use App\Models\Category;
use Livewire\Attributes\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public ?Category $category = null;

    #[Rule('required|string|min:3|max:255')]
    public string $name = '';

    public function mount(): void
    {
        if ($this->category) {
            $this->name = $this->category->name;
        }
    }

    public function save(): void
    {
        $this->validate();

        if ($this->category) {
            $this->category->update(['name' => $this->name]);
            session()->flash('success', 'Category updated successfully.');
        } else {
            Category::create(['name' => $this->name]);
            session()->flash('success', 'Category created successfully.');
        }

        $this->dispatch('category-saved');
    }
}; ?>

<form wire:submit="save" class="p-6">
    <h2 class="text-lg font-medium text-gray-900">
        {{ $category ? 'Edit Category' : 'Create Category' }}
    </h2>

    <div class="mt-6">
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" id="name" wire:model="name" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
        @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
    </div>

    <div class="flex justify-end mt-6">
        <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" wire:click="$dispatch('category-saved')">
            Cancel
        </button>
        <button type="submit" class="inline-flex justify-center px-4 py-2 ml-3 text-sm font-medium text-white border border-transparent rounded-md shadow-sm bg-primary hover:opacity-80 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            Save
        </button>
    </div>
</form>
