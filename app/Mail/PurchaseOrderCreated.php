<?php

namespace App\Mail;

use App\Models\PurchaseOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchaseOrderCreated extends Mailable
{
    use Queueable, SerializesModels;

    public PurchaseOrder $order;

    /**
     * Create a new message instance.
     */
    public function __construct(PurchaseOrder $order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject('Novo Pedido Criado - #' . $this->order->id)
                    ->view('mail.purchase-order-created')
                    ->with([
                        'order' => $this->order,
                        'customer' => $this->order->customer,
                        'product' => $this->order->product,
                    ]);
    }
}
