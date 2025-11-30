<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Create FAQ') }}</h2>
        <a href="{{ route('admin.faqs.index') }}" wire:navigate
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
            {{ __('common.cancel') }}
        </a>
    </div>

    <form wire:submit="save" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Question') }} ({{ __('English') }}) *</label>
                <input type="text" wire:model="formData.question_en" class="w-full px-3 py-2 border rounded-lg">
                @error('formData.question_en')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Question') }} ({{ __('Arabic') }})</label>
                <input type="text" wire:model="formData.question_ar" class="w-full px-3 py-2 border rounded-lg"
                    dir="rtl">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('Answer') }} ({{ __('English') }}) *</label>
                <textarea wire:model="formData.answer_en" rows="4" class="w-full px-3 py-2 border rounded-lg"></textarea>
                @error('formData.answer_en')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('Answer') }} ({{ __('Arabic') }})</label>
                <textarea wire:model="formData.answer_ar" rows="4" class="w-full px-3 py-2 border rounded-lg" dir="rtl"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Sort Order') }}</label>
                <input type="number" wire:model="formData.sort_order" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.faqs.index') }}" wire:navigate
                class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                {{ __('common.cancel') }}
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('common.save') }}
            </button>
        </div>
    </form>
</div>
