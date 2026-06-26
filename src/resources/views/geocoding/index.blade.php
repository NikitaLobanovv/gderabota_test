@extends('layouts.app')

@section('title', 'Поиск мест')

@section('content')

<div class="space-y-6">

    {{-- Task header --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-1">Поиск мест</h1>
        <p class="text-slate-500">
            Введите адрес Москвы — приложение покажет район, ближайшие станции метро, улицу и дом.
            Уникальные запросы сохраняются в БД.
        </p>
    </div>

    {{-- Search form --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form method="POST" action="{{ route('geocoding.search') }}">
            @csrf
            <label for="address" class="block text-sm font-semibold text-slate-600 mb-2">
                Адрес (только Москва)
            </label>
            <div class="flex gap-3">
                <input
                    id="address"
                    type="text"
                    name="address"
                    value="{{ old('address', $query) }}"
                    placeholder="Например: Арбат, 1 или Тверская улица 13"
                    autocomplete="off"
                    class="flex-1 border border-slate-300 rounded-xl px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent
                           text-slate-800 placeholder-slate-400"
                >
                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800
                           text-white font-semibold px-6 py-2.5 rounded-xl transition-colors"
                >
                    Найти
                </button>
            </div>

            @error('address')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </form>
    </div>

    {{-- Results --}}
    @if(!empty($results))
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">
                Результаты для «{{ $query }}» ({{ count($results) }})
            </h2>

            <div class="space-y-4">
                @foreach($results as $i => $result)
                    <div class="border border-slate-200 rounded-xl p-5
                                @if(isset($result['error'])) bg-red-50 border-red-200 @else bg-slate-50 @endif">

                        @if(isset($result['error']))
                            {{-- Error card --}}
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">⚠️</span>
                                <div>
                                    <p class="font-semibold text-red-700">Ошибка API</p>
                                    <p class="text-red-600 text-sm mt-1">{{ $result['error'] }}</p>
                                </div>
                            </div>
                        @else
                            {{-- Address card --}}
                            <div class="flex items-start gap-2 mb-4">
                                <span class="text-lg leading-none mt-0.5">📍</span>
                                <p class="font-bold text-indigo-700 text-base">{{ $result['full_address'] }}</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">

                                <div class="flex gap-2">
                                    <span class="text-slate-400 w-28 shrink-0">Район:</span>
                                    <span class="font-medium text-slate-700">{{ $result['district'] }}</span>
                                </div>

                                <div class="flex gap-2">
                                    <span class="text-slate-400 w-28 shrink-0">Улица:</span>
                                    <span class="font-medium text-slate-700">{{ $result['street'] }}</span>
                                </div>

                                <div class="flex gap-2">
                                    <span class="text-slate-400 w-28 shrink-0">Дом:</span>
                                    <span class="font-medium text-slate-700">
                                        {{ $result['house'] !== '—' ? $result['house'] : '—' }}
                                    </span>
                                </div>

                                <div class="flex gap-2">
                                    <span class="text-slate-400 w-28 shrink-0">Индекс:</span>
                                    <span class="font-medium text-slate-700">{{ $result['postal_code'] }}</span>
                                </div>

                                <div class="flex gap-2 sm:col-span-2">
                                    <span class="text-slate-400 w-28 shrink-0">🚇 Метро:</span>
                                    <span class="font-medium text-slate-700">
                                        {{ implode(' · ', $result['metro']) }}
                                    </span>
                                </div>

                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        </div>
    @elseif($query !== '')
        <div class="bg-white rounded-2xl shadow-sm p-6 text-center text-slate-400">
            По запросу «{{ $query }}» адресов в Москве не найдено.
        </div>
    @endif

    {{-- Search history --}}
    @if($searches->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">
                История уникальных запросов (из БД)
            </h2>
            <ul class="divide-y divide-slate-100">
                @foreach($searches as $search)
                    <li class="py-2 flex items-center justify-between text-sm">
                        <a href="{{ route('geocoding.search') }}"
                           onclick="
                               event.preventDefault();
                               document.getElementById('address').value = '{{ addslashes($search->query) }}';
                               document.getElementById('address').closest('form').submit();
                           "
                           class="text-indigo-600 hover:text-indigo-800 hover:underline cursor-pointer">
                            {{ $search->query }}
                        </a>
                        <span class="text-slate-400 text-xs">
                            {{ $search->created_at->format('d.m.Y H:i') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

</div>

@endsection
