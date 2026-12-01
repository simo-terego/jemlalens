<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.crm_index.cod_crm_board') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.crm_index.cod_crm_board_2') }}</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.marketplace.operations.crm.queue') }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.crm_index.call_queue') }}</a>
            <a href="{{ route('admin.marketplace.operations.crm.customers') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.crm_customers.customers') }}</a>
            <a href="{{ route('admin.marketplace.operations.crm.my_tasks') }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::assignment.my_tasks.title') }}</a>
            <a href="{{ route('admin.marketplace.assignment.rules.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::assignment.rules.index.title') }}</a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-4 md:grid-cols-3 xl:grid-cols-3">
        @foreach ($stages as $stage => $label)
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">{{ $label }} <span class="text-gray-500">({{ ($grouped[$stage] ?? collect())->count() }})</span></p>
                <div class="mt-3 space-y-2">
                    @foreach ($grouped[$stage] ?? [] as $case)
                        <a href="{{ route('admin.marketplace.operations.crm.show', $case->id) }}" class="block rounded-md border border-gray-200 bg-white p-3 text-sm hover:border-blue-400 dark:border-gray-700 dark:bg-gray-800">
                            <p class="font-semibold">{{ trans('marketplace::operations.crm_index.order_order', ['order' => $case->order?->increment_id]) }}</p>
                            <p class="text-gray-600 dark:text-gray-300">{{ $case->order?->customer_first_name }} {{ $case->order?->customer_last_name }}</p>
                            <p class="text-gray-600 dark:text-gray-300">{{ $case->city ?? '—' }} · {{ core()->formatBasePrice($case->cod_amount) }}</p>
                            <p class="text-xs text-gray-500">{{ trans('marketplace::operations.crm_index.calls_call_attempts_created', ['call_attempts' => $case->call_attempts, 'created_at' => $case->created_at->format('Y-m-d H:i')]) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-admin::layouts>
