<?php

namespace App\Jobs;

use App\Mail\PurchaseOrderCreated;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendPurchaseOrderEmail extends Job
{
    public PurchaseOrder $order;
    public int $tries = 3;
    public int $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(PurchaseOrder $order)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Ensure relationships are loaded
        $this->order->load(['customer', 'product']);
        
        // Validate customer email exists
        if (empty($this->order->customer->email)) {
            Log::error('Customer email is empty', ['order_id' => $this->order->id]);
            return;
        }
        
        Mail::to($this->order->customer->email)->send(new PurchaseOrderCreated($this->order));

        Log::info("Purchase order email sent successfully", [
            'order_id' => $this->order->id,
            'customer_email' => $this->order->customer->email
        ]);
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to send purchase order email after ' . $this->tries . ' attempts', [
            'order_id' => $this->order->id,
            'customer_email' => $this->order->customer->email,
            'error' => $exception->getMessage(),
        ]);
    }
}
