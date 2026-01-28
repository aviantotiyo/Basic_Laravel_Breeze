<?php

namespace App\Jobs;

use App\Models\DataCustomers;
use App\Models\DataBoardcastBulanan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GenerateMonthlyBroadcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $todayDay = now()->day;

        DataCustomers::where('user_active', 1)
            ->whereDay('date_tagihan', $todayDay)
            ->chunk(500, function ($customers) {

                $insertData = [];

                foreach ($customers as $customer) {

                    // CEK DUPLIKAT HARI INI
                    $exists = DataBoardcastBulanan::where('customers_id', $customer->id)
                        ->whereDate('created_at', today())
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $insertData[] = [
                        'id' => (string) Str::uuid(),
                        'customers_id' => $customer->id,
                        'waha_session' => 'default',
                        'broadcast_date' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // INSERT BATCH (CEPAT)
                if (!empty($insertData)) {
                    DataBoardcastBulanan::insert($insertData);
                }
            });
    }
}
