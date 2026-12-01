<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::souk.title') }}
    </x-slot:title>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::souk.title') }}</p>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($tasks->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::souk.empty') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::souk.product') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::souk.quantity_needed') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::souk.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::souk.price_paid') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::souk.market') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::souk.created') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($tasks as $task)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $task->product_name }} @if ($task->escalated_at) <span class="ml-1 rounded bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">{{ trans('marketplace::souk.escalated') }}</span> @endif</td>
                            <td class="px-4 py-3">{{ $task->quantity_needed }}</td>
                            <td class="px-4 py-3">{{ trans('marketplace::souk.'.$task->status) }}</td>
                            <td class="px-4 py-3">{{ $task->price_paid !== null ? number_format($task->price_paid, 2) : '—' }}</td>
                            <td class="px-4 py-3">{{ $task->source_market ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $task->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.marketplace.operations.souk.show', $task->id) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::souk.view') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
