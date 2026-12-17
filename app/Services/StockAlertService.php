<?php

namespace App\Services;

use App\Models\Material;
use Illuminate\Support\Facades\Log;

class StockAlertService
{
    protected TelegramService $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    public function checkMinimumStock(Material $material): void
    {
        $material->refresh();

        $stock = (float) $material->stok;
        $minimum = (float) $material->minimum_stock;

        // Jika stok kembali di atas minimum,
        // reset status agar notifikasi bisa dikirim lagi.
        if ($stock > $minimum) {
            if ($material->minimum_stock_notified) {
                $material->update([
                    'minimum_stock_notified' => false,
                ]);
            }

            return;
        }

        // Jangan mengirim notifikasi berulang.
        if ($material->minimum_stock_notified) {
            return;
        }

        $message =
            "⚠️ <b>MINIMUM STOCK ALERT</b>\n\n" .
            "Material: {$material->nama_material}\n" .
            "Kode: {$material->no_material}\n" .
            "Stok: {$stock}\n" .
            "Minimum: {$minimum}\n\n" .
            "Mohon segera dilakukan tindak lanjut.";

        try {
            $result = $this->telegram->sendMessage($message);

            if (!($result['ok'] ?? false)) {
                Log::error('Minimum stock notification failed', [
                    'material_id' => $material->id,
                    'response' => $result,
                ]);

                return;
            }

            // Tandai hanya jika Telegram berhasil mengirim.
            $material->update([
                'minimum_stock_notified' => true,
            ]);
        } catch (\Throwable $e) {
            Log::error('Telegram minimum stock exception', [
                'material_id' => $material->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
