<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::assignment.pending.title') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::assignment.pending.title') }}</p>

        <a href="{{ route('admin.marketplace.assignment.rules.index') }}"
            class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
            {{ trans('marketplace::assignment.rules.index.title') }}
        </a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($cases->isEmpty())
        <p class="mt-6 text-sm text-gray-600">{{ trans('marketplace::assignment.pending.no_pending') }}</p>
    @else
        <form method="POST" action="{{ route('admin.marketplace.assignment.assign') }}" class="mt-6">
            @csrf

            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-sm font-medium">{{ trans('marketplace::assignment.pending.assign_to') }}</label>
                    <select name="confirmer_id" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                        @foreach ($confirmers as $confirmer)
                            <option value="{{ $confirmer->id }}">{{ $confirmer->name }} ({{ $confirmer->email }})</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ trans('marketplace::assignment.pending.assign_selected') }}
                </button>
            </div>

            <div class="mt-4 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full bg-white text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3"><input type="checkbox" onclick="document.querySelectorAll('.case-check').forEach(c => c.checked = this.checked)"></th>
                            <th class="px-4 py-3">{{ trans('marketplace::assignment.pending.case') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::assignment.pending.order') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::assignment.pending.phone') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::assignment.pending.city') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::assignment.pending.amount') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::assignment.pending.created') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach ($cases as $case)
                            <tr>
                                <td class="px-4 py-3"><input type="checkbox" class="case-check" name="case_ids[]" value="{{ $case->id }}"></td>
                                <td class="px-4 py-3 font-medium">#{{ $case->id }}</td>
                                <td class="px-4 py-3">{{ $case->order?->increment_id ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $case->customer_phone ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $case->city ?? '—' }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($case->cod_amount) }}</td>
                                <td class="px-4 py-3">{{ $case->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>

        <div class="mt-4">
            {{ $cases->links() }}
        </div>
    @endif
</x-admin::layouts>
