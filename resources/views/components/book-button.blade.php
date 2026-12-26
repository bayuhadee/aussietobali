@props(['package' => 'custom'])
@php
    $item = config("aussietobali.packages.{$package}");
    $price = $item['price'] ? 'Starting from AUD $'.$item['price'].' (≈ '.App\Support\Price::idr($item['price']).')' : 'Custom Quote (AUD/IDR)';
@endphp
<button type="button" data-book="{{ $package }}" data-title="{{ $item['name'] }}" data-price="{{ $price }}" {{ $attributes }}>{{ $slot }}</button>
