<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Intern;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFinanceController extends Controller
{
    use RecordsActivity;

    public function ledger(Request $request)
    {
        $query = WalletTransaction::with('wallet.intern.user')->latest();

        if ($request->filled('type')) {
            $query->whereHas('wallet', function($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        if ($request->filled('intern_id')) {
            $query->whereHas('wallet', function($q) use ($request) {
                $q->where('intern_id', $request->intern_id);
            });
        }

        $transactions = $query->paginate(20);
        $interns = Intern::with('user')->get();

        return view('admin.finance.ledger', compact('transactions', 'interns'));
    }

    public function savings()
    {
        $savings = Wallet::where('type', 'farewell')
            ->with('intern.user')
            ->orderByDesc('balance')
            ->get();

        $totalPool = $savings->sum('balance');

        return view('admin.finance.savings', compact('savings', 'totalPool'));
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'intern_id' => 'required|exists:interns,id',
            'type' => 'required|in:personal,farewell',
            'amount' => 'required|numeric',
            'direction' => 'required|in:credit,debit',
            'description' => 'required|string|max:255',
        ]);

        $wallet = Wallet::where('intern_id', $request->intern_id)
            ->where('type', $request->type)
            ->firstOrFail();

        DB::transaction(function() use ($request, $wallet) {
            $amount = abs($request->amount);
            
            if ($request->direction === 'credit') {
                $wallet->increment('balance', $amount);
            } else {
                $wallet->decrement('balance', $amount);
            }

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'source' => 'manual_adjustment',
                'amount' => $amount,
                'direction' => $request->direction,
                'description' => $request->description,
            ]);
        });

        $this->audit('WALLET_ADJUSTED', $wallet, [
            'amount' => $request->amount,
            'direction' => $request->direction,
            'reason' => $request->description
        ]);

        return back()->with('success', 'Digital asset adjustment complete.');
    }
}
