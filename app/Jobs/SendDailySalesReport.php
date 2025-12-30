<?php

namespace App\Jobs;

use App\Mail\DailySalesReport;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get today's date
        $today = Carbon::today();
        
        // Get all orders created today
        $orders = Order::with('orderItems.product', 'user')
            ->whereDate('created_at', $today)
            ->get();

        // Calculate total sales
        $totalSales = $orders->sum('total_amount');

        // Get admin user
        $admin = User::where('is_admin', true)->first();

        if ($admin && $orders->isNotEmpty()) {
            Mail::to($admin->email)->send(
                new DailySalesReport(
                    $orders,
                    $totalSales,
                    $today->format('F j, Y')
                )
            );
        }
    }
}
