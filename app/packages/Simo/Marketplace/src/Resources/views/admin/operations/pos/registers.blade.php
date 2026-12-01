<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.pos_registers.pos_registers') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.dashboard.pos_registers') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <p class="font-semibold">{{ trans('marketplace::operations.pos_registers.open_a_register') }}</p>
        <form method="POST" action="{{ route('admin.marketplace.operations.pos.registers.open') }}" class="mt-3 flex flex-wrap items-end gap-3">
            @csrf
            <div>
                <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.pos_registers.register_name') }}</label>
                <input type="text" name="name" value="Main till" required class="mt-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
            <div>
                <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.pos_registers.opening_cash_mad') }}</label>
                <input type="number" step="0.01" min="0" name="opening_cash" value="0" required class="mt-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            </div>
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white">{{ trans('marketplace::operations.pos_registers.open_register') }}</button>
        </form>
        @if ($activeRegister)
            <p class="mt-3 text-sm">{{ trans('marketplace::operations.pos_registers.active_register') }} <strong>{{ $activeRegister->name }}</strong> — <a href="{{ route('admin.marketplace.operations.pos.sale') }}" class="text-blue-600 underline">{{ trans('marketplace::operations.pos_registers.go_to_sale_screen') }}</a></p>
        @endif
    </div>

    @if ($registers->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::operations.dashboard.no_registers_yet') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_history.register') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.opened_by') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.opened') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.dispatch_shipments.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.opening') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.expected') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.counted') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.difference') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($registers as $register)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $register->name }}</td>
                            <td class="px-4 py-3">{{ trans('marketplace::operations.pos_registers.admin_opened_by', ['opened_by' => $register->opened_by]) }}</td>
                            <td class="px-4 py-3">{{ $register->opened_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">{{ ucfirst($register->status) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($register->opening_cash) }}</td>
                            <td class="px-4 py-3">{{ $register->expected_cash !== null ? core()->formatBasePrice($register->expected_cash) : '—' }}</td>
                            <td class="px-4 py-3">{{ $register->closing_cash !== null ? core()->formatBasePrice($register->closing_cash) : '—' }}</td>
                            <td class="px-4 py-3">{{ $register->difference !== null ? core()->formatBasePrice($register->difference) : '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($register->status === 'open')
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.registers.select', $register->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.pos_registers.use') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.registers.close', $register->id) }}" class="flex items-center gap-1">
                                            @csrf
                                            <input type="number" step="0.01" min="0" name="closing_cash" placeholder="{{ trans('marketplace::operations.pos_registers.counted_cash') }}" required class="w-32 rounded-md border border-gray-300 px-2 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800">
                                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.pos_registers.close') }}</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
