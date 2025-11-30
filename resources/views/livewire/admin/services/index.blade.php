<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('common.services') }}</h2>
        <a href="{{ route('admin.services.create') }}" wire:navigate
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            {{ __('common.create') }} {{ __('common.services') }}
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.description') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.price') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($services as $service)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">{{ $service->name }}</td>
                            <td class="px-6 py-4">{{ \Illuminate\Support\Str::limit($service->description, 50) }}</td>
                            <td class="px-6 py-4">
                                {{ $service->price ? '$' . number_format($service->price, 2) : 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $service->is_active ? __('common.active') : __('common.inactive') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.services.edit', $service->id) }}" wire:navigate
                                    class="text-blue-600 hover:text-blue-800">
                                    {{ __('common.edit') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                {{ __('No services found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $services->links() }}
        </div>
    </div>
</div>
