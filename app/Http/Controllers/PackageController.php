<?php

namespace App\Http\Controllers;

use App\Support\Seo;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __invoke(string $slug): View
    {
        $key = collect(config('package_pages'))->search(fn (array $page) => $page['slug'] === $slug);
        $package = config("aussietobali.packages.{$key}");
        $page = config("package_pages.{$key}");
        $page['description'] = str_replace(':price', (string) $package['price'], $page['description']);

        return view('package', [
            'key' => $key,
            'package' => $package,
            'page' => $page,
            'path' => "bali-activities/{$slug}",
            'schemas' => Seo::packagePage("bali-activities/{$slug}", $package, $page),
        ]);
    }
}
