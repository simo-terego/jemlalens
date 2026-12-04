<x-admin::layouts>
    <x-slot:title>
        {{ $section->exists ? 'Edit Homepage Section' : 'Add Homepage Section' }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $section->exists ? 'Edit Homepage Section' : 'Add Homepage Section' }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $section->exists ? route('admin.marketplace.sections.update', $section->id) : route('admin.marketplace.sections.store') }}" class="mt-6 flex max-w-3xl flex-col gap-5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @if ($section->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.name') }}</label>
                <input type="text" name="name" value="{{ old('name', $section->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.type') }}</label>
                <select name="type" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                    @foreach (\Simo\Marketplace\Models\HomepageSection::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $section->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.channel') }}</label>
                <input type="text" name="channel" value="{{ old('channel', $section->channel) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.sort_order') }}</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" min="0" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::admin.sections_form.lower_numbers_show_first') }}</p>
            </div>
        </div>

        <div>
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                <input type="checkbox" name="status" value="1" @checked(old('status', $section->status))> {{ trans('marketplace::admin.sections_form.active_show_on_homepage') }}
            </label>
        </div>

        @include('marketplace::admin.sections._fields', ['section' => $section])

        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::admin.sections_form.save_section') }}</button>
            <a href="{{ route('admin.marketplace.sections.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::admin.sections_form.cancel') }}</a>
        </div>
    </form>
</x-admin::layouts>
