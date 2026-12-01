<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Repositories\AbandonedCartReminderRepository;
use Simo\Marketplace\Support\WhatsApp\WhatsAppService;

/**
 * Send WhatsApp reminders for abandoned carts.
 *
 * A cart counts as abandoned when it is untouched for the configured
 * delay (default 60 minutes). Each cart is reminded at most once
 * ever: the reminder row is written before sending, so a retry or a
 * second run can never send twice. Carts without a customer phone
 * are skipped. Sends through the configured WhatsApp provider (the
 * log provider by default).
 */
class SendAbandonedCartReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:whatsapp:abandoned-carts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp reminders for carts abandoned longer than the configured delay (once per cart).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $delay = (int) (core()->getConfigData('sales.marketplace.whatsapp.abandoned_cart_delay_minutes') ?? 60);
        $includeProducts = (bool) (core()->getConfigData('sales.marketplace.whatsapp.abandoned_cart_include_products') ?? true);

        $carts = DB::table('cart')
            ->where('is_active', 1)
            ->whereNotNull('customer_id')
            ->where('updated_at', '<=', now()->subMinutes(max(1, $delay)))
            ->orderBy('updated_at')
            ->limit(100)
            ->get();

        $sent = 0;
        $skipped = 0;

        foreach ($carts as $cart) {
            $existing = app(AbandonedCartReminderRepository::class)->findOneWhere(['cart_id' => $cart->id]);

            if ($existing) {
                continue;
            }

            $phone = DB::table('addresses')
                ->where('cart_id', $cart->id)
                ->whereNotNull('phone')
                ->orderByDesc('default_address')
                ->value('phone')
                ?? DB::table('addresses')
                    ->where('customer_id', $cart->customer_id)
                    ->whereNotNull('phone')
                    ->orderByDesc('default_address')
                    ->value('phone');

            if (! $phone) {
                $skipped++;

                continue;
            }

            app(AbandonedCartReminderRepository::class)->create([
                'cart_id' => $cart->id,
                'customer_id' => $cart->customer_id,
                'phone' => (string) $phone,
                'reminded_at' => now(),
            ]);

            $productNames = $includeProducts
                ? DB::table('cart_items')->where('cart_id', $cart->id)->pluck('name')->all()
                : [];

            WhatsAppService::sendAbandonedCartReminder((string) $phone, $productNames);

            $sent++;
        }

        $this->info("Sent {$sent} abandoned-cart reminders, skipped {$skipped} carts without a phone.");

        return self::SUCCESS;
    }
}
