@extends('layouts.app')

@section('content')

<div class="space-y-6">

    {{-- Task header --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-1">Задача #1. MySQL</h1>
        <p class="text-slate-500">
            Для каждого артикула вывести поставщика (или поставщиков) с <strong>максимальной ценой</strong>.
            Артикулы и поставщики на выводе могут повторяться.
        </p>
    </div>

    {{-- SQL query --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">SQL-запрос</h2>
        <pre class="bg-slate-800 text-green-300 rounded-xl p-5 text-sm overflow-x-auto leading-relaxed">SELECT   s1.article,
         s1.dealer,
         s1.price
FROM     shop  s1
WHERE    s1.price = (
             SELECT MAX(s2.price)
             FROM   shop s2
             WHERE  s2.article = s1.article
         )
ORDER BY s1.article;</pre>
    </div>

    {{-- Result table --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">
            Результат запроса ({{ count($results) }} строк)
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-indigo-50 text-indigo-700 uppercase text-xs tracking-wider">
                        <th class="text-left px-4 py-3 rounded-tl-lg">Артикул</th>
                        <th class="text-left px-4 py-3">Поставщик</th>
                        <th class="text-right px-4 py-3 rounded-tr-lg">Цена (макс.)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($results as $row)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3 font-mono text-slate-700">{{ $row->article }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-indigo-100 text-indigo-800 font-bold px-2 py-0.5 rounded">
                                    {{ $row->dealer }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-emerald-700">
                                ${{ number_format($row->price, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-slate-400">Нет данных</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-3 text-xs text-slate-400">
            * Артикул <strong>0002</strong> встречается дважды, так как поставщики A и D предлагают одинаковую максимальную цену (10.99).
        </p>
    </div>

    {{-- All data reference --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">
            Исходные данные таблицы <code class="font-mono bg-slate-100 px-1 rounded">shop</code>
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wider">
                        <th class="text-right px-4 py-2">id</th>
                        <th class="text-left  px-4 py-2">article</th>
                        <th class="text-left  px-4 py-2">dealer</th>
                        <th class="text-right px-4 py-2">price</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($allRows as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-2 text-right text-slate-400">{{ $row->id }}</td>
                            <td class="px-4 py-2 font-mono">{{ $row->article }}</td>
                            <td class="px-4 py-2">{{ $row->dealer }}</td>
                            <td class="px-4 py-2 text-right">${{ number_format($row->price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
