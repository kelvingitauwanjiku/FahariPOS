<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;

class CriticalProductsAlert extends Mailable
{
    use Queueable, SerializesModels;

    public Collection $products;
    public int $days;

    /**
     * Create a new message instance.
     */
    public function __construct(Collection $products, int $days = 7)
    {
        $this->products = $products;
        $this->days = $days;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject("Critical Products Alert")
                    ->view('emails.critical-products-alert')
                    ->with([
                        'products' => $this->products,
                        'days' => $this->days,
                    ]);
    }
}
