<?php
// FILE: app/Http/Controllers/Admin/AdminTransactionController.php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\RentPayment;
use Illuminate\Http\Request;
 
/**
 * AdminTransactionController
 * ---------------------------
 * Platform-wide transaction log for the Super Admin.
 * Shows all rent payments across all landlords and tenants.
 */
class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = RentPayment::with(['tenant', 'landlord', 'lease.property']);
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('tenant', fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }
 
        /*
        | Summary totals for the header cards.
        */
        $totalCollected = RentPayment::where('status', 'paid')->sum('amount_paid');
        $totalOverdue   = RentPayment::where('status', 'overdue')->count();
 
        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);
 
        return view('admin.transactions.index', compact(
            'transactions',
            'totalCollected',
            'totalOverdue'
        ));
    }
}
