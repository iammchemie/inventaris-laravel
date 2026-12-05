@php
    $transaction = $transaction ?? null;
    $selectedItem = old('item_id', $transaction->item_id ?? ($selectedItemId ?? ''));
@endphp

<div class="row g-3">
    <div class="col-md-7">
        <label for="item_id" class="form-label">Barang <span class="text-danger">*</span></label>
        <select class="form-select @error('item_id') is-invalid @enderror" id="item_id" name="item_id" required>
            <option value="">-- Pilih Barang --</option>
            @foreach ($items as $item)
                <option value="{{ $item->id }}" data-stock="{{ $item->stock }}" data-unit="{{ $item->unit }}"
                    @selected((string) $selectedItem === (string) $item->id)>
                    {{ $item->code }} - {{ $item->name }}
                </option>
            @endforeach
        </select>
        <div class="form-text" id="stockInfo">Pilih barang untuk melihat stok tersedia.</div>
        @error('item_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-5">
        <label for="type" class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="masuk" @selected(old('type', $transaction->type ?? '') === 'masuk')>Barang Masuk</option>
            <option value="keluar" @selected(old('type', $transaction->type ?? '') === 'keluar')>Barang Keluar</option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
        <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity"
            value="{{ old('quantity', $transaction->quantity ?? '') }}" min="1" placeholder="Contoh: 10" required>
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="transaction_date" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
        <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" id="transaction_date"
            name="transaction_date" value="{{ old('transaction_date', isset($transaction) ? $transaction->transaction_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
            max="{{ now()->format('Y-m-d') }}" required>
        @error('transaction_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12">
        <label for="note" class="form-label">Catatan</label>
        <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3"
            placeholder="Keterangan tambahan, misalnya nomor surat jalan">{{ old('note', $transaction->note ?? '') }}</textarea>
        @error('note')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>Simpan
    </button>
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@push('scripts')
    <script>
        const itemSelect = document.getElementById('item_id');
        const stockInfo = document.getElementById('stockInfo');

        function refreshStockInfo() {
            const option = itemSelect.options[itemSelect.selectedIndex];
            if (option && option.dataset.stock !== undefined) {
                stockInfo.textContent = 'Stok tersedia saat ini: ' + option.dataset.stock + ' ' + option.dataset.unit;
            } else {
                stockInfo.textContent = 'Pilih barang untuk melihat stok tersedia.';
            }
        }

        itemSelect.addEventListener('change', refreshStockInfo);
        refreshStockInfo();
    </script>
@endpush
