<div>
    <h3 class="text-lg font-semibold mb-4">{{ __('Upload Report') }}</h3>

    <form wire:submit="upload" class="mb-6">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.file') }}</label>
                <input type="file" wire:model="file" class="w-full px-3 py-2 border rounded-lg">
                @error('file')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.description') }}</label>
                <textarea wire:model="notes" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('Upload') }}
            </button>
        </div>
    </form>

    <!-- Reports List -->
    <div>
        <h4 class="font-semibold mb-3">{{ __('Uploaded Reports') }}</h4>
        <div class="space-y-2">
            @forelse($reports as $report)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div>
                        <p class="font-medium">{{ $report->file_name }}</p>
                        <p class="text-sm text-gray-500">{{ $report->uploaded_by->name }} -
                            {{ $report->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                    <a href="{{ $uploadService->getUrl($report->file_path) }}" target="_blank"
                        class="text-blue-600 hover:text-blue-800">
                        {{ __('View') }}
                    </a>
                </div>
            @empty
                <p class="text-gray-500">{{ __('No reports uploaded') }}</p>
            @endforelse
        </div>
    </div>
</div>
