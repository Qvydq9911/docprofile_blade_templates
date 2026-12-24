@php
    $_rs = $company->ratingSummary();
    $_full = str_repeat('★', round($_rs['avg']));
    $_empty = str_repeat('☆', 5 - round($_rs['avg']));
@endphp
@if ($_rs['count'] > 0)
    <span class="text-amber-400 tracking-tight leading-none">{{ $_full }}{{ $_empty }}</span>
    <span class="text-gray-700">{{ number_format($_rs['avg'], 1) }}</span>
    <span class="text-gray-400">({{ $_rs['count'] }})</span>
@endif
