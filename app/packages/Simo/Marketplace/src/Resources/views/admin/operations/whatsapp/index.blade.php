<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::conversations.title') }}
    </x-slot:title>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::conversations.title') }}</p>
        <span class="rounded-md bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ trans('marketplace::conversations.ai') }}: {{ $provider }}</span>
    </div>

    @if (! $aiEnabled)
        <div class="mt-4 rounded-md bg-yellow-50 p-4 text-sm text-yellow-700">{{ trans('marketplace::whatsapp.ai_disabled_notice') }}</div>
    @endif

    @if ($provider === 'log')
        <div class="mt-4 rounded-md bg-yellow-50 p-4 text-sm text-yellow-700">{{ trans('marketplace::whatsapp.provider_log_notice') }}</div>
    @endif

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($conversations->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::conversations.empty') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::conversations.phone') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::conversations.order') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::conversations.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::conversations.ai') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::conversations.last_message') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($conversations as $conversation)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $conversation->customer_phone }}</td>
                            <td class="px-4 py-3">{{ $conversation->order_id ?? '—' }}</td>
                            <td class="px-4 py-3">{{ trans('marketplace::conversations.'.$conversation->status) }}</td>
                            <td class="px-4 py-3">{{ $conversation->ai_paused ? trans('marketplace::conversations.ai_paused') : trans('marketplace::conversations.ai_on') }}</td>
                            <td class="px-4 py-3">{{ $conversation->last_message_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.marketplace.operations.whatsapp.show', $conversation->id) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::conversations.reply') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
