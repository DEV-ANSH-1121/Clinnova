<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold">{{ __('common.settings') }}</h2>
    </div>

    <form wire:submit="save" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Clinic Name') }} ({{ __('English') }})</label>
                <input type="text" wire:model="formData.clinic_name_en" class="w-full px-3 py-2 border rounded-lg">
                @error('formData.clinic_name_en')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Clinic Name') }} ({{ __('Arabic') }})</label>
                <input type="text" wire:model="formData.clinic_name_ar" class="w-full px-3 py-2 border rounded-lg"
                    dir="rtl">
                @error('formData.clinic_name_ar')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.phone') }}</label>
                <input type="text" wire:model="formData.phone" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.email') }}</label>
                <input type="email" wire:model="formData.email" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('WhatsApp') }}</label>
                <input type="text" wire:model="formData.whatsapp" class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Logo') }}</label>
                <input type="file" wire:model="logo" class="w-full px-3 py-2 border rounded-lg">
                @if ($settings->logo)
                    <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo"
                        class="mt-2 w-32 h-32 object-cover rounded">
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Appointment Reminder Days') }}</label>
                <input type="number" wire:model="formData.appointment_reminder_days"
                    class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('Follow Up Days') }}</label>
                <input type="number" wire:model="formData.follow_up_days" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('common.save') }}
            </button>
        </div>
    </form>
</div>
