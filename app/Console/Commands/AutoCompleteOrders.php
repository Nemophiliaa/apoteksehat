<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class AutoCompleteOrders extends Command
{
    protected $signature   = 'orders:auto-complete';
    protected $description = 'Auto complete shipped orders if user has not confirmed within 1 day';

    public function handle(): void
    {
        $cutoff = Carbon::now()->subDay();

        $orders = Order::where('status', 'shipped')
            ->where('updated_at', '<=', $cutoff)
            ->get();

        $count = 0;
        foreach ($orders as $order) {
            $order->update(['status' => 'completed']);
            $count++;
        }

        $this->info("Auto-completed {$count} order(s).");
    }
}

?> 