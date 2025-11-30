<?php

namespace App\Livewire\Admin\Gallery;

use Livewire\Component;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;

class Index extends Component
{
    public ?int $selectedCategoryId = null;

    public function mount()
    {
        $firstCategory = GalleryCategory::where('is_active', true)->orderBy('sort_order')->first();
        $this->selectedCategoryId = $firstCategory?->id;
    }

    public function selectCategory(int $categoryId)
    {
        $this->selectedCategoryId = $categoryId;
    }

    public function render()
    {
        $categories = GalleryCategory::where('is_active', true)->orderBy('sort_order')->get();
        $images = collect();

        if ($this->selectedCategoryId) {
            $category = GalleryCategory::find($this->selectedCategoryId);
            if ($category) {
                $images = $category->images()->where('is_active', true)->get();
            }
        }

        return view('livewire.admin.gallery.index', [
            'categories' => $categories,
            'images' => $images,
        ])->layout('layouts.admin', ['title' => __('common.gallery')]);
    }
}
