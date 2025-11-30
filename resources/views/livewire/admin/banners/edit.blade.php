<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Edit Banner') }}</h2>
        <a href="{{ route('admin.banners.index') }}" wire:navigate
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
            {{ __('common.cancel') }}
        </a>
    </div>

    <form wire:submit="save" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.title') }} ({{ __('English') }}) *</label>
                <input type="text" wire:model="formData.title_en" class="w-full px-3 py-2 border rounded-lg">
                @error('formData.title_en')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.title') }} ({{ __('Arabic') }})</label>
                <input type="text" wire:model="formData.title_ar" class="w-full px-3 py-2 border rounded-lg"
                    dir="rtl">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Image') }}</label>
                <input type="file" wire:model="image" class="w-full px-3 py-2 border rounded-lg">
                @if ($banner->image)
                    <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner"
                        class="mt-2 w-32 h-32 object-cover rounded">
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('External URL') }}</label>
                <input type="url" wire:model="formData.external_url" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Sort Order') }}</label>
                <input type="number" wire:model="formData.sort_order" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.banners.index') }}" wire:navigate
                class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                {{ __('common.cancel') }}
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('common.save') }}
            </button>
        </div>
    </form>
</div>
