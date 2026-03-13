@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">거래 상세</h2>

        <dl class="space-y-3">
            <div>
                <dt class="text-sm text-gray-500">유형</dt>
                <dd class="font-medium">{{ $transaction->type === 'income' ? '📈 수입' : '📉 지출' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">카테고리</dt>
                <dd class="font-medium">{{ $transaction->category }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">금액</dt>
                <dd class="font-bold {{ $transaction->type === 'income' ? 'text-blue-600' : 'text-red-600' }}">
                    ₩{{ number_format($transaction->amount) }}
                </dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">설명</dt>
                <dd>{{ $transaction->description ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">거래일</dt>
                <dd>{{ $transaction->transaction_date->format('Y-m-d') }}</dd>
            </div>
        </dl>

        <div class="flex gap-2 mt-6">
            <a href="{{ route('transactions.edit', $transaction) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">수정</a>
            <a href="{{ route('transactions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">목록</a>
        </div>
    </div>
@endsection
