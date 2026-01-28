<?php

namespace App\Jobs;

use App\Models\DataBoardcastBulanan;
use App\Services\WahaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;


class SendWahaBroadcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        DataBoardcastBulanan::with('customer')
            ->where('task_broadcast', 0)
            ->chunk(100, function ($broadcasts) {

                foreach ($broadcasts as $item) {
                    $customer = $item->customer;

                    if (!$customer) continue;

                    $payload = [
                        'chatId' => $customer->no_wa . '@c.us',
                        'reply_to' => null,
                        'text' => "Hi, {$customer->nama}\n\n"
                            . "Berikut ini adalah jumlah tagihan anda: "
                            . number_format($customer->nilai_tagihan, 0, ',', '.'),
                        'linkPreview' => true,
                        'linkPreviewHighQuality' => false,
                        'session' => $item->waha_session ?? 'default',
                    ];

                    $response = WahaService::sendText($payload);

                    // LOG REQUEST
                    Log::info('WAHA REQUEST', [
                        'payload' => $payload,
                    ]);

                    // LOG RESPONSE
                    Log::info('WAHA RESPONSE', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    if ($response->successful()) {
                        $item->update([
                            'task_broadcast' => 1,
                            'status_broadcast' => 'sent',
                        ]);
                    } else {
                        $item->update([
                            'status_broadcast' => 'failed',
                        ]);
                    }
                }
            });
    }
}
