<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $type = $request->input('type');
        $itemId = $request->input('item_id');

        $transactions = StockTransaction::with(['item.category', 'user'])
            ->when($search, function ($query, $search) {
                $query->whereHas('item', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($itemId, function ($query, $itemId) {
                $query->where('item_id', $itemId);
            })
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $items = Item::orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'items', 'search', 'type', 'itemId'));
    }

    public function create(Request $request): View
    {
        return view('transactions.create', [
            'items' => Item::orderBy('name')->get(),
            'selectedItemId' => $request->input('item_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTransaction($request);

        DB::transaction(function () use ($validated) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
            $this->applyStock($item, $validated['type'], $validated['quantity']);

            StockTransaction::create([
                ...$validated,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi stok berhasil dicatat.');
    }

    public function edit(StockTransaction $transaction): View
    {
        return view('transactions.edit', [
            'transaction' => $transaction->load('item'),
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, StockTransaction $transaction): RedirectResponse
    {
        $validated = $this->validateTransaction($request);

        DB::transaction(function () use ($validated, $transaction) {
            $itemIds = array_unique([$transaction->item_id, $validated['item_id']]);

            $items = Item::whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldItem = $items[$transaction->item_id];
            $this->revertStock($oldItem, $transaction->type, $transaction->quantity);

            $newItem = $items[$validated['item_id']];
            $this->applyStock($newItem, $validated['type'], $validated['quantity']);

            $transaction->update($validated);
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi stok berhasil diperbarui.');
    }

    public function destroy(StockTransaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($transaction) {
            $item = Item::lockForUpdate()->findOrFail($transaction->item_id);
            $this->revertStock($item, $transaction->type, $transaction->quantity);

            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi stok berhasil dihapus.');
    }

    private function validateTransaction(Request $request): array
    {
        return $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'type' => ['required', 'in:masuk,keluar'],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang yang dipilih tidak valid.',
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'type.in' => 'Jenis transaksi tidak valid.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah minimal 1.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Format tanggal tidak valid.',
            'transaction_date.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',
            'note.max' => 'Catatan maksimal 500 karakter.',
        ]);
    }

    private function applyStock(Item $item, string $type, int $quantity): void
    {
        if ($type === 'masuk') {
            $item->stock += $quantity;
        } else {
            if ($item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Stok tersedia saat ini {$item->stock} {$item->unit}.",
                ]);
            }

            $item->stock -= $quantity;
        }

        $item->save();
    }

    private function revertStock(Item $item, string $type, int $quantity): void
    {
        if ($type === 'masuk') {
            if ($item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Transaksi tidak dapat diubah karena stok barang sudah terpakai.',
                ]);
            }

            $item->stock -= $quantity;
        } else {
            $item->stock += $quantity;
        }

        $item->save();
    }
}
