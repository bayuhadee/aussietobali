<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Requests\CustomTourRequest;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class InquiryController extends Controller
{
    /** Send the visitor to WhatsApp with a pre-filled booking message. */
    public function booking(BookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $package = config("aussietobali.packages.{$data['package']}");
        $price = $package['price'] ? " (from AUD \${$package['price']})" : '';

        return redirect()->away(WhatsApp::link(sprintf(
            "G'day AussieToBali! My name is %s. I'd like to book \"%s\"%s for %s on %s. Can you send me availability and final AUD quote? Cheers!",
            $data['name'],
            $package['name'],
            $price,
            $this->travellers($data['guests']),
            $this->date($data['date']),
        )));
    }

    /** Return to the page with the tour builder with a message that is ready to send. */
    public function customTour(CustomTourRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $interests = collect($data['interests'] ?? [])
            ->map(fn (string $key) => config("aussietobali.interests.{$key}.value"))
            ->join(', ') ?: 'General Bali Highlights';

        $message = sprintf(
            "G'day AussieToBali! We are %s arriving on %s for %s. We're keen on: %s. Please send us a free custom itinerary & quote in AUD!",
            $this->travellers($data['travellers']),
            $this->date($data['arrival_date']),
            $data['days'].' '.Str::plural('day', (int) $data['days']),
            $interests,
        );

        return back()
            ->withFragment('custom-tour')
            ->withInput()
            ->with('quote', ['message' => $message, 'link' => WhatsApp::link($message)]);
    }

    private function travellers(int|string $count): string
    {
        return $count.' '.Str::plural('traveller', (int) $count);
    }

    private function date(string $date): string
    {
        return Carbon::parse($date)->format('D j F Y');
    }
}
