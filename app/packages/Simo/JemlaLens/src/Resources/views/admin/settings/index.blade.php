<x-admin::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.admin.settings.title') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.settings.heading') }}</p>

    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ trans('jemlalens::app.admin.settings.description') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 max-w-xl rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ route('admin.jemlalens.settings.update') }}">
            @csrf

            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.settings.language_label') }}</p>

            <div class="mt-3 space-y-2">
                @foreach (['ar' => trans('jemlalens::app.admin.settings.arabic'), 'fr' => trans('jemlalens::app.admin.settings.french'), 'en' => trans('jemlalens::app.admin.settings.english')] as $code => $label)
                    <label class="flex cursor-pointer items-center gap-3 rounded-md border border-gray-200 px-4 py-3 text-sm dark:border-gray-700">
                        <input
                            type="radio"
                            name="locale"
                            value="{{ $code }}"
                            @checked($currentLocale === $code)
                            class="accent-emerald-600"
                        >

                        <span class="font-medium text-gray-800 dark:text-white">{{ $label }}</span>

                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $code }}</span>
                    </label>
                @endforeach
            </div>

            @error('locale')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.settings.language_hint') }}</p>

            <button
                type="submit"
                @disabled(! $localeAvailable)
                class="mt-5 rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
            >
                {{ trans('jemlalens::app.admin.settings.save') }}
            </button>
        </form>
    </div>
</x-admin::layouts>
