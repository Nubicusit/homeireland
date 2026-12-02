<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RecordItemViewJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    protected int $itemId;
    protected int $type; // 1 = Property, 2 = Automobile

    public function __construct(int $itemId, int $type = 1)
    {
        $this->itemId = $itemId;
        $this->type = $type;
    }

    public function handle(): void
    {
        try {
            $existing = DB::table('item_views')
                ->where('property_id', $this->itemId)
                ->where('type', $this->type)
                ->first();

            if ($existing) {
                DB::table('item_views')
                    ->where('id', $existing->id)
                    ->increment('count');
            } else {
                DB::table('item_views')->insert([
                    'property_id' => $this->itemId,
                    'type' => $this->type,
                    'count' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error("Failed to record item view for ID {$this->itemId}: " . $e->getMessage());
        }
    }
}

