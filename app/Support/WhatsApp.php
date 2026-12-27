<?php

namespace App\Support;

class WhatsApp
{
    public static function link(string $message): string
    {
        return 'https://wa.me/'.config('aussietobali.whatsapp').'?text='.rawurlencode($message);
    }

    /** A message with blank travel details for the visitor to fill in. */
    public static function enquiry(?string $tour = null): string
    {
        $opening = $tour ? "I'm interested in booking the {$tour}." : "I'm interested in booking a Bali trip.";

        return self::link(implode("\n", [
            "Hi Aussie to Bali! {$opening}",
            '',
            'Travel Date:',
            'Number of Travellers:',
            'Hotel Location:',
            'Special Requests:',
            '',
            'Could you please provide availability and the total price?',
        ]));
    }
}
