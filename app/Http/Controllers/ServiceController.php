<?php

namespace App\Http\Controllers;

use App\Support\Price;
use App\Support\Seo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __invoke(string $service): View
    {
        $page = config("service_pages.{$service}");
        $price = config("aussietobali.packages.{$page['book']}.price");
        $values = [':price' => (string) $price, ':idr' => $price ? Price::idr($price) : ''];

        $page['faqs'] = array_map(
            fn (array $faq) => [...$faq, 'a' => strtr($faq['a'], $values)],
            $page['faqs'],
        );

        return view('service', [
            'slug' => $service,
            'page' => $page,
            'schemas' => Seo::servicePage($service, $page),
            'others' => array_diff_key(config('service_pages'), [$service => true]),
        ]);
    }
}
