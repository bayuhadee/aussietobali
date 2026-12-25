@props(['name', 'bag'])
@error($name, $bag)
    <p data-error class="mt-1.5 text-xs font-semibold text-aussiered">{{ $message }}</p>
@enderror
