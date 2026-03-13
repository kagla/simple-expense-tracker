<div class="space-y-4">
    {{-- 유형 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">유형</label>
        <select name="type" class="w-full border rounded-lg px-3 py-2" required>
            <option value="income" @selected(old('type', $transaction->type ?? '') === 'income')>수입</option>
            <option value="expense" @selected(old('type', $transaction->type ?? '') === 'expense')>지출</option>
        </select>
        @error('type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- 카테고리 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">카테고리</label>
        <input type="text" name="category" value="{{ old('category', $transaction->category ?? '') }}"
               class="w-full border rounded-lg px-3 py-2" placeholder="예: 식비, 교통비, 월급" required>
        @error('category') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- 금액 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">금액</label>
        <input type="number" name="amount" value="{{ old('amount', $transaction->amount ?? '') }}"
               class="w-full border rounded-lg px-3 py-2" step="0.01" min="0" placeholder="0" required>
        @error('amount') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- 설명 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">설명 (선택)</label>
        <textarea name="description" class="w-full border rounded-lg px-3 py-2" rows="2"
                  placeholder="메모를 입력하세요">{{ old('description', $transaction->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- 날짜 --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">거래일</label>
        <input type="date" name="transaction_date"
               value="{{ old('transaction_date', isset($transaction) ? $transaction->transaction_date->format('Y-m-d') : date('Y-m-d')) }}"
               class="w-full border rounded-lg px-3 py-2" required>
        @error('transaction_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>
