@php
    $svc = app(\App\Services\CompanyComparisonService::class);
    $rows = (!empty($all)) ? $svc->all() : ((!isset($rows) || empty($rows)) ? $svc->top($limit ?? 6) : $rows);
    $compact = $compact ?? false;
@endphp
@if (!empty($rows))
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="text-left px-3 py-3">#</th>
                    <th class="text-left px-3 py-3">Компания</th>
                    @unless ($compact)
                        <th class="text-left px-3 py-3">Тип</th>
                        <th class="text-left px-3 py-3">Отрасль</th>
                        <th class="text-left px-3 py-3">Город</th>
                    @endunless
                    <th class="text-center px-3 py-3">Док.</th>
                    <th class="text-center px-3 py-3">Рейтинг</th>
                    <th class="text-center px-3 py-3">Балл</th>
                    @unless ($compact)
                        <th class="text-center px-3 py-3">ИНН</th>
                        <th class="text-center px-3 py-3">Дир.</th>
                        <th class="text-center px-3 py-3">Гор.</th>
                        <th class="text-center px-3 py-3">Отр.</th>
                    @endunless
                    <th class="text-right px-3 py-3">Скач.</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($rows as $i => $r)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-3 text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-3 py-3">
                            <a href="{{ url('/company/' . $r['id']) }}" class="font-medium text-gray-900 hover:text-blue-700 truncate block max-w-[200px]">{{ $r['name'] }}</a>
                            <div class="text-xs text-gray-500">ИНН {{ $r['inn'] }}</div>
                        </td>
                        @unless ($compact)
                            <td class="px-3 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r['type']==='ПАО' ? 'bg-purple-50 text-purple-700' : ($r['type']==='ООО' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-700') }}">{{ $r['type'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-xs text-gray-600 truncate max-w-[120px]">{{ $r['industry'] }}</td>
                            <td class="px-3 py-3 text-xs text-gray-600">{{ $r['city'] }}</td>
                        @endunless
                        <td class="px-3 py-3 text-center"><span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $r['documents_count'] }}</span></td>
                        <td class="px-3 py-3 text-center">
                            <div class="flex items-center justify-center gap-0.5 text-yellow-500 text-xs">
                                @for ($s = 0; $s < 5; $s++)
                                    @if ($s < round($r['avg_rating']))★@else☆@endif
                                @endfor
                            </div>
                            <div class="text-xs font-semibold text-gray-700">{{ $r['avg_rating'] }}</div>
                            <div class="text-[10px] text-gray-400">{{ $r['reviews_count'] }} оц.</div>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $r['criteria_score']>=80 ? 'bg-emerald-50 text-emerald-700' : ($r['criteria_score']>=60 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">{{ $r['criteria_score'] }}</span>
                        </td>
                        @unless ($compact)
                            <td class="px-3 py-3 text-center">{{ $r['has_inn'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-center">{{ $r['has_director'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-center">{{ $r['has_city'] ? '✅' : '❌' }}</td>
                            <td class="px-3 py-3 text-center">{{ $r['has_industry'] ? '✅' : '❌' }}</td>
                        @endunless
                        <td class="px-3 py-3 text-right font-semibold text-gray-700">{{ $r['downloads'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @unless ($compact)
        <p class="text-xs text-gray-500 px-3 py-2 border-t border-gray-100">✅ — поле заполнено · ❌ — отсутствует · Балл — средний по 4 критериям (макс. 100)</p>
    @endunless
</div>
@endif
