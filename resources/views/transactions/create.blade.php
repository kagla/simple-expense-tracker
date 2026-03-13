@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">새 거래 등록</h2>

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            @include('transactions._form')

            <div class="flex gap-2 mt-6">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">등록</button>
                <a href="{{ route('transactions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">취소</a>
            </div>
        </form>
    </div>
@endsection
