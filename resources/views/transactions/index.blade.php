@extends('layouts.app')

@php
    $categoryColors = [
        '식비' => 'bg-orange-100 text-orange-700',
        '교통비' => 'bg-blue-100 text-blue-700',
        '쇼핑' => 'bg-pink-100 text-pink-700',
        '문화생활' => 'bg-purple-100 text-purple-700',
        '의료' => 'bg-red-100 text-red-700',
        '월급' => 'bg-green-100 text-green-700',
        '용돈' => 'bg-lime-100 text-lime-700',
        '기타' => 'bg-gray-100 text-gray-700',
    ];
@endphp

@section('content')
    {{-- 요약 카드 --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
            <p class="text-sm font-medium text-green-600 mb-1">총 수입</p>
            <p class="text-2xl font-bold text-green-700">₩{{ number_format($totalIncome) }}</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
            <p class="text-sm font-medium text-red-600 mb-1">총 지출</p>
            <p class="text-2xl font-bold text-red-700">₩{{ number_format($totalExpense) }}</p>
        </div>
        <div class="{{ $balance >= 0 ? 'bg-blue-50 border-blue-200' : 'bg-red-50 border-red-200' }} border rounded-xl p-5 text-center">
            <p class="text-sm font-medium {{ $balance >= 0 ? 'text-blue-600' : 'text-red-600' }} mb-1">잔액</p>
            <p class="text-2xl font-bold {{ $balance >= 0 ? 'text-blue-700' : 'text-red-700' }}">₩{{ number_format($balance) }}</p>
        </div>
    </div>

    {{-- 거래 추가 폼 --}}
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-800 mb-4">새 거래 추가</h2>

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- 거래 유형 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">거래 유형</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="type" value="income" {{ old('type', 'expense') === 'income' ? 'checked' : '' }}
                                   class="w-4 h-4 text-green-600 focus:ring-green-500">
                            <span class="text-sm text-gray-700">수입</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="type" value="expense" {{ old('type', 'expense') === 'expense' ? 'checked' : '' }}
                                   class="w-4 h-4 text-red-600 focus:ring-red-500">
                            <span class="text-sm text-gray-700">지출</span>
                        </label>
                    </div>
                    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- 카테고리 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">카테고리</label>
                    <select name="category" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">선택하세요</option>
                        <option value="식비" @selected(old('category') === '식비')>식비</option>
                        <option value="교통비" @selected(old('category') === '교통비')>교통비</option>
                        <option value="쇼핑" @selected(old('category') === '쇼핑')>쇼핑</option>
                        <option value="문화생활" @selected(old('category') === '문화생활')>문화생활</option>
                        <option value="의료" @selected(old('category') === '의료')>의료</option>
                        <option value="월급" @selected(old('category') === '월급')>월급</option>
                        <option value="용돈" @selected(old('category') === '용돈')>용돈</option>
                        <option value="기타" @selected(old('category') === '기타')>기타</option>
                    </select>
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- 금액 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">금액 (₩)</label>
                    <input type="number" name="amount" value="{{ old('amount') }}" required min="0" step="1"
                           placeholder="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- 날짜 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">날짜</label>
                    <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('transaction_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- 메모 --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">메모 (선택사항)</label>
                    <input type="text" name="description" value="{{ old('description') }}"
                           placeholder="메모를 입력하세요"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                    저장하기
                </button>
            </div>
        </form>
    </div>

    {{-- 거래 내역 목록 --}}
    <div class="mb-4">
        <h2 class="text-lg font-bold text-gray-800">거래 내역</h2>
    </div>

    @forelse($transactions as $transaction)
        <div class="bg-white rounded-xl shadow p-5 mb-3 relative hover:shadow-md transition-shadow">
            {{-- 삭제 버튼 (우측 상단) --}}
            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                  class="absolute top-3 right-3"
                  onsubmit="return confirm('정말 삭제하시겠습니까?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg p-1.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex-1">
                    {{-- 날짜 --}}
                    <p class="text-xs text-gray-400 mb-2">{{ $transaction->transaction_date->format('Y년 m월 d일') }}</p>

                    {{-- 배지들 --}}
                    <div class="flex items-center gap-2 mb-1">
                        {{-- 카테고리 배지 --}}
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium {{ $categoryColors[$transaction->category] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $transaction->category }}
                        </span>
                        {{-- 수입/지출 배지 --}}
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium {{ $transaction->type === 'income' ? 'bg-green-50 text-green-600 ring-1 ring-green-200' : 'bg-red-50 text-red-600 ring-1 ring-red-200' }}">
                            {{ $transaction->type === 'income' ? '수입' : '지출' }}
                        </span>
                    </div>

                    {{-- 메모 --}}
                    @if($transaction->description)
                        <p class="text-sm text-gray-500 mt-1">{{ $transaction->description }}</p>
                    @endif
                </div>

                {{-- 금액 --}}
                <div class="text-right">
                    <p class="text-xl font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $transaction->type === 'income' ? '+' : '-' }}₩{{ number_format($transaction->amount) }}
                    </p>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow p-12 text-center">
            <p class="text-gray-400 text-lg mb-2">📭</p>
            <p class="text-gray-400">아직 등록된 거래가 없습니다.</p>
            <p class="text-gray-300 text-sm mt-1">위 폼에서 첫 거래를 추가해보세요!</p>
        </div>
    @endforelse
@endsection
