<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::assignment.my_tasks.title') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::assignment.my_tasks.title') }}</p>

    <div class="mt-4 grid gap-4 md:grid-cols-3">
        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-sm text-gray-500">{{ trans('marketplace::assignment.my_tasks.open_cases') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $stats['open'] }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-sm text-gray-500">{{ trans('marketplace::assignment.my_tasks.confirmed') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $stats['confirmed'] }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-sm text-gray-500">{{ trans('marketplace::assignment.my_tasks.confirmation_rate') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $stats['confirmation_rate'] }}%</p>
        </div>
    </div>

    @if ($cases->isEmpty())
        <p class="mt-6 text-sm text-gray-600">{{ trans('marketplace::assignment.my_tasks.no_tasks') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
            <table class="w-full bg-white text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.my_tasks.case') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.my_tasks.order') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.my_tasks.stage') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.my_tasks.phone') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.my_tasks.amount') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($cases as $case)
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $case->id }}</td>
                            <td class="px-4 py-3">{{ $case->order?->increment_id ?? '—' }}</td>
                            <td class="px-4 py-3">{{ trans('marketplace::reports.status_'.$case->status) }}</td>
                            <td class="px-4 py-3">{{ $case->customer_phone ?? '—' }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($case->cod_amount) }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.marketplace.operations.crm.show', $case->id) }}"
                                    class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                                    {{ trans('marketplace::assignment.my_tasks.open') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $cases->links() }}
        </div>
    @endif
</x-admin::layouts>
