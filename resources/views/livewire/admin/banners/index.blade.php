<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('common.banners') }}</h2>
        <a href="{{ route('admin.banners.create') }}" wire:navigate
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            {{ __('common.create') }} {{ __('common.banners') }}
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.title') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.image') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('Link Type') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($banners as $banner)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">{{ $banner->title ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                @if ($banner->image)
                                    <img src="{{ asset('storage/' . $banner->image) }}" alt=""
                                        class="w-16 h-16 object-cover rounded">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ ucfirst($banner->link_type ?? 'N/A') }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $banner->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $banner->is_active ? __('common.active') : __('common.inactive') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.banners.edit', $banner->id) }}" wire:navigate
                                    class="text-blue-600 hover:text-blue-800">
                                    {{ __('common.edit') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                {{ __('No banners found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $banners->links() }}
        </div>
    </div>
</div>
