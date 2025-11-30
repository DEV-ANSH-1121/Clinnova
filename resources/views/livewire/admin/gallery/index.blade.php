<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('common.gallery') }}</h2>
        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            {{ __('Upload Image') }}
        </button>
    </div>

    <!-- Category Tabs -->
    <div class="mb-6">
        <div class="flex gap-2 border-b">
            @foreach ($categories as $category)
                <button wire:click="selectCategory({{ $category->id }})"
                    class="px-4 py-2 border-b-2 {{ $selectedCategoryId === $category->id ? 'border-blue-600 text-blue-600' : 'border-transparent' }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Gallery Images -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($images as $image)
            <div class="relative group">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->title }}"
                    class="w-full h-48 object-cover rounded-lg">
                <div
                    class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                    <div class="flex gap-2">
                        <button class="px-3 py-1 bg-white text-black rounded">{{ __('common.edit') }}</button>
                        <button class="px-3 py-1 bg-red-500 text-white rounded">{{ __('common.delete') }}</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500 py-10">
                {{ __('No images in this category') }}
            </div>
        @endforelse
    </div>
</div>
