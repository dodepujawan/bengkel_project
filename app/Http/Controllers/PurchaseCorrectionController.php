<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Services\PurchaseCorrectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseCorrectionController extends Controller
{
    public function create(Purchase $purchase, PurchaseCorrectionService $corrections): View|RedirectResponse
    {
        if ($reason = $corrections->unavailableReason($purchase)) {
            return redirect()->route('purchases.show', $purchase)->withErrors(['purchase' => $reason]);
        }

        $purchase->load(['supplier', 'items']);

        return view('purchases.correction', compact('purchase'));
    }

    public function store(Request $request, Purchase $purchase, PurchaseCorrectionService $corrections): RedirectResponse
    {
        $data = $request->validate([
            'correction_date' => ['required', 'date', 'after_or_equal:'.$purchase->posted_at?->toDateString(), 'before_or_equal:today'],
            'reason' => ['required', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.purchase_item_id' => ['required', 'integer', 'distinct', 'exists:purchase_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:0', 'max:999999'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);

        $corrections->correct($purchase, $data, (int) $request->user()->id);

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Koreksi pembelian berhasil dicatat. Stok, nilai FIFO, dan saldo supplier sudah diperbarui.');
    }
}
