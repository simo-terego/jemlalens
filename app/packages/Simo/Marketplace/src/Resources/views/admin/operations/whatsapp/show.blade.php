<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::conversations.title') }}
    </x-slot:title>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $conversation->customer_phone }}</p>
        <a href="{{ route('admin.marketplace.operations.whatsapp.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::conversations.back') }}</a>
    </div>

    @if (! $aiEnabled)
        <div class="mt-4 rounded-md bg-yellow-50 p-4 text-sm text-yellow-700">{{ trans('marketplace::whatsapp.ai_disabled_notice') }}</div>
    @endif

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 flex flex-wrap gap-2">
        @if ($conversation->ai_paused)
            <form method="POST" action="{{ route('admin.marketplace.operations.whatsapp.resume-ai', $conversation->id) }}">
                @csrf
                <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::conversations.resume_ai') }}</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.marketplace.operations.whatsapp.pause-ai', $conversation->id) }}">
                @csrf
                <button type="submit" class="rounded-md bg-yellow-500 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::conversations.pause_ai') }}</button>
            </form>
        @endif

        @if ($conversation->cod_case_id)
            <form method="POST" action="{{ route('admin.marketplace.operations.whatsapp.resend-confirmation', $conversation->id) }}">
                @csrf
                <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::conversations.resend_confirmation') }}</button>
            </form>
        @endif
    </div>

    <div class="mt-6 space-y-3">
        @foreach ($messages as $message)
            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-800 {{ $message->direction === 'out' ? 'bg-blue-50 dark:bg-gray-800' : 'bg-white dark:bg-gray-900' }}">
                <p class="text-xs font-semibold text-gray-500">{{ $message->direction === 'out' ? trans('marketplace::conversations.outbound') : trans('marketplace::conversations.inbound') }} · {{ $message->created_at->format('Y-m-d H:i') }}</p>
                <p class="mt-2 text-sm text-gray-800 dark:text-white">{{ $message->body }}</p>
                @if ($message->intent)
                    <p class="mt-2 text-xs text-gray-500">{{ trans('marketplace::conversations.intent') }}: {{ $message->intent }}</p>
                @endif
                @if ($message->product_id)
                    <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::conversations.product_mentioned') }}: #{{ $message->product_id }}</p>
                @endif
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.marketplace.operations.whatsapp.reply', $conversation->id) }}" class="mt-6">
        @csrf
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300" for="body">{{ trans('marketplace::conversations.reply') }}</label>
        <textarea id="body" name="body" rows="3" required placeholder="{{ trans('marketplace::conversations.reply_placeholder') }}" class="mt-2 w-full rounded-md border border-gray-300 p-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"></textarea>
        <button type="submit" class="mt-3 rounded-md bg-blue-600 px-4 py-2 text-xs font-semibold text-white">{{ trans('marketplace::conversations.send') }}</button>
    </form>
</x-admin::layouts>
