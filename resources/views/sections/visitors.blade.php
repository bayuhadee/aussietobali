<dl id="visitors" data-url="{{ route('visit.store') }}" data-token="{{ csrf_token() }}" class="pt-8 flex flex-wrap items-center justify-center sm:justify-start gap-x-6 gap-y-2 text-sm text-slate-300">
    <div class="w-full sm:w-auto text-center font-bold text-white"><i class="fa-solid fa-users text-aussiered mr-2" aria-hidden="true"></i>Visitors</div>
    @foreach (['day' => 'Today', 'month' => 'This month', 'year' => 'This year'] as $period => $label)
        <div class="flex items-baseline gap-1.5">
            <dt class="text-xs">{{ $label }}</dt>
            <dd data-period="{{ $period }}" class="font-bold text-white tabular-nums">{{ number_format($visitors[$period]) }}</dd>
        </div>
    @endforeach
</dl>
