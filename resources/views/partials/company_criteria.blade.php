@php
    $cs = $company->criteriaSummary();
@endphp
@if (!empty($cs['criteria']))
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <i data-lucide="award" class="w-5 h-5 text-amber-600"></i>
            Критерии оценки компании
        </h3>
        <div class="text-center">
            <div class="text-3xl font-bold {{ $cs['total_score'] >= 80 ? 'text-emerald-600' : ($cs['total_score'] >= 60 ? 'text-amber-600' : 'text-red-600') }}">
                {{ $cs['total_score'] }}
            </div>
            <div class="text-xs text-gray-500">из 100</div>
        </div>
    </div>

    <div class="space-y-4">
        @foreach ($cs['criteria'] as $c)
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">{{ $c['name'] }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ $c['count'] }} {{ trans_choice('оценка|оценки|оценок', $c['count']) }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-yellow-500 text-sm leading-none">
                            @for ($i = 0; $i < 5; $i++){{ $i < round($c['rating']) ? '★' : '☆' }}@endfor
                        </div>
                        <div class="text-xs font-semibold text-gray-700 mt-1">{{ $c['rating'] }}/5</div>
                    </div>
                </div>
                <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden mb-2">
                    <div class="h-full rounded-full" style="width: {{ $c['percent'] }}%; background: {{ $c['percent'] >= 80 ? '#10b981' : ($c['percent'] >= 60 ? '#f59e0b' : '#ef4444') }};"></div>
                </div>
                @if (!empty($c['comments']))
                    <div class="mt-2 space-y-1">
                        @foreach ($c['comments'] as $comment)
                            <div class="text-xs text-gray-600 italic border-l-2 border-gray-300 pl-2 py-0.5">{{ $comment }}</div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-4 pt-4 border-t border-gray-200 text-xs text-gray-500">
        Всего оценок: {{ $cs['reviews_count'] }} · Средний балл: {{ $cs['total_score'] }}/100
    </div>
</div>
@endif
