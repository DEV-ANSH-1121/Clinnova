<div>
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold">{{ __('common.offers') }}</h2>
        <a href="{{ route('admin.offers.create') }}" wire:navigate
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            {{ __('common.create') }} {{ __('common.offers') }}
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
                            {{ __('Price Before') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('Price After') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                            {{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($offers as $offer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">{{ $offer->title }}</td>
                            <td class="px-6 py-4">
                                @if ($offer->image)
                                    <img src="{{ asset('storage/' . $offer->image) }}" alt=""
                                        class="w-16 h-16 object-cover rounded">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $offer->price_before ? '$' . number_format($offer->price_before, 2) : 'N/A' }}</td>
                            <td class="px-6 py-4">
                                {{ $offer->price_after ? '$' . number_format($offer->price_after, 2) : 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $offer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $offer->is_active ? __('common.active') : __('common.inactive') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.offers.edit', $offer->id) }}" wire:navigate
                                    class="text-blue-600 hover:text-blue-800">
                                    {{ __('common.edit') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                {{ __('No offers found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $offers->links() }}
        </div>
    </div>
</div>
