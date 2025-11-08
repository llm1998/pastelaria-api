<?php

namespace App\Observers;

use App\Jobs\SendPurchaseOrderEmail;

class PurchaseOrderObserver
{
    /**
     * Handle the PurchaseOrder "created" event.
     */
    public function created($purchaseOrder): void
    {
        dispatch(new SendPurchaseOrderEmail($purchaseOrder));
    }

    /**
     * Handle the PurchaseOrder "updated" event.
     */
    public function updated($purchaseOrder): void
    {
        // Logic to execute when a PurchaseOrder is updated
    }

    /**
     * Handle the PurchaseOrder "deleted" event.
     */
    public function deleted($purchaseOrder): void
    {
        // Logic to execute when a PurchaseOrder is deleted
    }

    /**
     * Handle the PurchaseOrder "restored" event.
     */
    public function restored($purchaseOrder): void
    {
        // Logic to execute when a PurchaseOrder is restored
    }

    /**
     * Handle the PurchaseOrder "force deleted" event.
     */
    public function forceDeleted($purchaseOrder): void
    {
        // Logic to execute when a PurchaseOrder is force deleted
    }
}