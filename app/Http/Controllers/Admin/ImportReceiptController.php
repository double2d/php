<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\ImportReceipt;
use App\Models\ImportReceiptDetail;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ImportReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = ImportReceipt::with(['supplier', 'user'])->withCount('details')->latest();

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->input('supplier_id'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        $receipts = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.import-receipts.index', compact('receipts', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $books = Book::orderBy('title')->get(['id', 'title', 'price', 'stock_quantity']);

        return view('admin.import-receipts.create', compact('suppliers', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'note' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.book_id' => ['required', 'exists:books,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.import_price' => ['required', 'numeric', 'min:0'],
        ]);

        $receipt = DB::transaction(function () use ($validated) {
            $totalAmount = 0;
            foreach ($validated['items'] as $row) {
                $totalAmount += (int) $row['quantity'] * (float) $row['import_price'];
            }

            $receipt = ImportReceipt::create([
                'supplier_id' => $validated['supplier_id'],
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($validated['items'] as $row) {
                ImportReceiptDetail::create([
                    'import_receipt_id' => $receipt->id,
                    'book_id' => $row['book_id'],
                    'quantity' => (int) $row['quantity'],
                    'import_price' => (float) $row['import_price'],
                ]);

                Book::where('id', $row['book_id'])->increment('stock_quantity', (int) $row['quantity']);
            }

            return $receipt;
        });

        return redirect()->route('admin.import-receipts.show', $receipt)
            ->with('success', "Đã tạo phiếu nhập kho #{$receipt->id} và cộng tồn kho thành công.");
    }

    public function show(ImportReceipt $importReceipt)
    {
        $importReceipt->load(['supplier', 'user', 'details.book']);
        return view('admin.import-receipts.show', compact('importReceipt'));
    }
}
