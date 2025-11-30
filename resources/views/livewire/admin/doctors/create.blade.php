<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('Create Doctor') }}</h2>
        <a href="{{ route('admin.doctors.index') }}" wire:navigate
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
            {{ __('common.cancel') }}
        </a>
    </div>

    <form wire:submit="save" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.name') }} ({{ __('English') }}) *</label>
                <input type="text" wire:model="formData.name_en" class="w-full px-3 py-2 border rounded-lg">
                @error('formData.name_en')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.name') }} ({{ __('Arabic') }})</label>
                <input type="text" wire:model="formData.name_ar" class="w-full px-3 py-2 border rounded-lg"
                    dir="rtl">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.email') }} *</label>
                <input type="email" wire:model="formData.email" class="w-full px-3 py-2 border rounded-lg">
                @error('formData.email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.password') }} *</label>
                <input type="password" wire:model="formData.password" class="w-full px-3 py-2 border rounded-lg">
                @error('formData.password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.phone') }}</label>
                <input type="text" wire:model="formData.phone" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Specialization') }}</label>
                <select wire:model="formData.specialization_id" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">{{ __('Select Specialization') }}</option>
                    @foreach ($specializations as $spec)
                        <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Experience') }} ({{ __('years') }})</label>
                <input type="number" wire:model="formData.experience_years" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Default Fee') }}</label>
                <input type="number" step="0.01" wire:model="formData.default_fee"
                    class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Profile Image') }}</label>
                <input type="file" wire:model="profileImage" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.doctors.index') }}" wire:navigate
                class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                {{ __('common.cancel') }}
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('common.save') }}
            </button>
        </div>
    </form>
</div>
