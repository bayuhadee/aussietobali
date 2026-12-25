<div {{ $attributes->class('flex text-amber-400') }} role="img" aria-label="5 out of 5 stars">
    @for ($i = 0; $i < 5; $i++)
        <i class="fa-solid fa-star"></i>
    @endfor
</div>
