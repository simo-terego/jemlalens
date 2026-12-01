<x-admin::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.admin.suppliers.title') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.suppliers.heading') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($suppliers->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('jemlalens::app.admin.suppliers.empty') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.name') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.type') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.city') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.contact') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.verified') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.rating') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.created') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $supplier->name }}</td>

                            <td class="px-4 py-3">{{ trans('jemlalens::app.admin.suppliers.type_'.$supplier->type) }}</td>

                            <td class="px-4 py-3">{{ $supplier->city ?? '—' }}</td>

                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $supplier->phone ?? $supplier->whatsapp ?? '—' }}</td>

                            <td class="px-4 py-3">
                                @if ($supplier->verified)
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('jemlalens::app.admin.suppliers.verified') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">—</span>
                                @endif
                            </td>

                            <td class="px-4 py-3">{{ number_format($supplier->rating, 1) }}</td>

                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $supplier->created_at->format('Y-m-d') }}</td>

                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    @if (! $supplier->verified)
                                        <form method="POST" action="{{ route('admin.jemlalens.suppliers.approve', $supplier->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">{{ trans('jemlalens::app.admin.suppliers.approve') }}</button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.jemlalens.suppliers.reject', $supplier->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">{{ trans('jemlalens::app.admin.suppliers.reject') }}</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.jemlalens.suppliers.unverify', $supplier->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-700">{{ trans('jemlalens::app.admin.suppliers.unverify') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
