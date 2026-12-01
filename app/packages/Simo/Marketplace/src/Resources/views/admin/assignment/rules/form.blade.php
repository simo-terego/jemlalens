<x-admin::layouts>
    <x-slot:title>
        {{ $rule ? trans('marketplace::assignment.rules.form.title_edit', ['name' => $rule->name]) : trans('marketplace::assignment.rules.form.title_new') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $rule ? trans('marketplace::assignment.rules.form.title_edit', ['name' => $rule->name]) : trans('marketplace::assignment.rules.form.title_new') }}</p>

        <a href="{{ route('admin.marketplace.assignment.rules.index') }}"
            class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
            {{ trans('marketplace::assignment.rules.form.back') }}
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $rule ? route('admin.marketplace.assignment.rules.update', $rule->id) : route('admin.marketplace.assignment.rules.store') }}" class="mt-6 space-y-4">
        @csrf
        @if ($rule)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-medium">{{ trans('marketplace::assignment.rules.form.name') }}</label>
            <input type="text" name="name" value="{{ old('name', $rule?->name) }}" required
                class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ trans('marketplace::assignment.rules.form.confirmer') }}</label>
            <select name="confirmer_id" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                <option value="">{{ trans('marketplace::assignment.rules.form.any_confirmer') }}</option>
                @foreach ($confirmers as $confirmer)
                    <option value="{{ $confirmer->id }}" @selected((int) old('confirmer_id', $rule?->confirmer_id) === (int) $confirmer->id)>{{ $confirmer->name }} ({{ $confirmer->email }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">{{ trans('marketplace::assignment.rules.form.max_cases') }}</label>
            <input type="number" min="1" max="1000" name="max_cases" value="{{ old('max_cases', $rule?->max_cases) }}"
                class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $rule?->is_active ?? true))>
                {{ trans('marketplace::assignment.rules.form.active') }}
            </label>

            <div>
                <label class="block text-sm font-medium">{{ trans('marketplace::assignment.rules.form.sort_order') }}</label>
                <input type="number" min="0" max="1000" name="sort_order" value="{{ old('sort_order', $rule?->sort_order ?? 0) }}"
                    class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            </div>
        </div>

        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ trans('marketplace::assignment.rules.form.save') }}
        </button>
    </form>
</x-admin::layouts>
