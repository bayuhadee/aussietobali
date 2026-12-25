<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __invoke(string $service): View
    {
        $page = config("service_pages.{$service}");
        $price = config("aussietobali.packages.{$page['book']}.price");

        $page['faqs'] = array_map(
            fn (array $faq) => [...$faq, 'a' => str_replace(':price', (string) $price, $faq['a'])],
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
