<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::assignment.rules.index.title') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::assignment.rules.index.title') }}</p>

        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.marketplace.assignment.distribute') }}">
                @csrf
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ trans('marketplace::assignment.rules.index.distribute') }}
                </button>
            </form>

            <a href="{{ route('admin.marketplace.assignment.pending') }}"
                class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                {{ trans('marketplace::assignment.pending.title') }}
            </a>

            <a href="{{ route('admin.marketplace.assignment.rules.create') }}"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::assignment.rules.index.create_rule') }}
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if ($rules->isEmpty())
        <p class="mt-6 text-sm text-gray-600">{{ trans('marketplace::assignment.rules.index.no_rules') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
            <table class="w-full bg-white text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.rules.index.name') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.rules.index.confirmer') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.rules.index.max_cases') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.rules.index.active') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.rules.index.sort') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::assignment.rules.index.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($rules as $rule)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $rule->name }}</td>
                            <td class="px-4 py-3">
                                @if ($rule->confirmer)
                                    <a href="{{ route('admin.marketplace.assignment.confirmers.show', $rule->confirmer->id) }}" class="text-blue-600 hover:underline">{{ $rule->confirmer->name }}</a>
                                @else
                                    {{ trans('marketplace::assignment.rules.index.round_robin') }}
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $rule->max_cases ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $rule->is_active ? '✓' : '—' }}</td>
                            <td class="px-4 py-3">{{ $rule->sort_order }}</td>
                            <td class="px-4 py-3">
                                <span class="flex gap-2">
                                    <a href="{{ route('admin.marketplace.assignment.rules.edit', $rule->id) }}"
                                        class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                                        {{ trans('marketplace::assignment.rules.index.edit') }}
                                    </a>
                                    <form method="POST" action="{{ route('admin.marketplace.assignment.rules.destroy', $rule->id) }}"
                                        onsubmit="return confirm('{{ trans('marketplace::assignment.rules.index.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-zinc-50">
                                            {{ trans('marketplace::assignment.rules.index.delete') }}
                                        </button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $rules->links() }}
        </div>
    @endif
</x-admin::layouts>
