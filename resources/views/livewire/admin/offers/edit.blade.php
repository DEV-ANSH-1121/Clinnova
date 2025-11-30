<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Edit Offer') }}</h2>
        <a href="{{ route('admin.offers.index') }}" wire:navigate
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

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('common.description') }}
                    ({{ __('English') }})</label>
                <textarea wire:model="formData.description_en" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('common.description') }}
                    ({{ __('Arabic') }})</label>
                <textarea wire:model="formData.description_ar" rows="3" class="w-full px-3 py-2 border rounded-lg" dir="rtl"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Price Before') }}</label>
                <input type="number" step="0.01" wire:model="formData.price_before"
                    class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Price After') }}</label>
                <input type="number" step="0.01" wire:model="formData.price_after"
                    class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Start Date') }}</label>
                <input type="date" wire:model="formData.start_date" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('End Date') }}</label>
                <input type="date" wire:model="formData.end_date" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Image') }}</label>
                <input type="file" wire:model="image" class="w-full px-3 py-2 border rounded-lg">
                @if ($offer->image)
                    <img src="{{ asset('storage/' . $offer->image) }}" alt="Offer"
                        class="mt-2 w-32 h-32 object-cover rounded">
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.offers.index') }}" wire:navigate
                class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                {{ __('common.cancel') }}
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('common.save') }}
            </button>
        </div>
    </form>
</div>
