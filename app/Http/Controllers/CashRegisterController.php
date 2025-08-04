<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class CashRegisterController extends Controller
{
    public function index()
    {
        $cashRegisters = CashRegister::with(['openedBy', 'closedBy'])
            ->latest()
            ->paginate(20);

        $openRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        return Inertia::render('CashRegister/Index', [
            'cashRegisters' => $cashRegisters,
            'openRegister' => $openRegister,
        ]);
    }

    public function showOpenForm()
    {
        // Check if user already has an open register
        $existingRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if ($existingRegister) {
            return redirect()->route('cash-register.index')
                ->with('error', 'You already have an open cash register.');
        }

        return Inertia::render('CashRegister/Open');
    }

    public function open(Request $request)
    {
        $request->validate([
            'opening_balance' => 'required|numeric|min:0',
            'opening_notes' => 'nullable|string|max:1000',
        ]);

        // Check if user already has an open register
        $existingRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if ($existingRegister) {
            return redirect()->route('cash-register.index')
                ->with('error', 'You already have an open cash register.');
        }

        $cashRegister = CashRegister::create([
            'name' => 'Cash Register - ' . auth()->user()->name,
            'opened_by' => auth()->id(),
            'opening_balance' => $request->opening_balance,
            'opening_notes' => $request->opening_notes,
            'status' => 'open',
            'opened_at' => now(),
            'total_sales' => 0,
            'transaction_count' => 0,
        ]);

        return redirect()->route('pos.index')
            ->with('message', 'Cash register opened successfully! You can now start making sales.');
    }

    public function showCloseForm(CashRegister $cashRegister)
    {
        if ($cashRegister->status !== 'open' || $cashRegister->opened_by !== auth()->id()) {
            return redirect()->route('cash-register.index')
                ->with('error', 'Invalid cash register.');
        }

        $cashRegister->load(['sales' => function ($query) {
            $query->where('status', 'completed')
                  ->selectRaw('cash_register_id, SUM(total_amount) as total_sales, COUNT(*) as transaction_count')
                  ->groupBy('cash_register_id');
        }]);

        $expectedBalance = $cashRegister->opening_balance + $cashRegister->total_sales;

        return Inertia::render('CashRegister/Close', [
            'cashRegister' => $cashRegister,
            'expectedBalance' => $expectedBalance,
        ]);
    }

    public function close(Request $request, CashRegister $cashRegister)
    {
        $request->validate([
            'closing_balance' => 'required|numeric|min:0',
            'closing_notes' => 'nullable|string|max:1000',
        ]);

        if ($cashRegister->status !== 'open' || $cashRegister->opened_by !== auth()->id()) {
            return redirect()->route('cash-register.index')
                ->with('error', 'Invalid cash register.');
        }

        $expectedBalance = $cashRegister->opening_balance + $cashRegister->total_sales;
        $difference = $request->closing_balance - $expectedBalance;

        $cashRegister->update([
            'closed_by' => auth()->id(),
            'closing_balance' => $request->closing_balance,
            'expected_balance' => $expectedBalance,
            'difference' => $difference,
            'closing_notes' => $request->closing_notes,
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return redirect()->route('cash-register.index')
            ->with('message', 'Cash register closed successfully!');
    }

    public function show(CashRegister $cashRegister)
    {
        $cashRegister->load([
            'openedBy',
            'closedBy',
            'sales' => function ($query) {
                $query->with('saleItems.product')
                      ->where('status', 'completed')
                      ->latest();
            }
        ]);

        return Inertia::render('CashRegister/Show', [
            'cashRegister' => $cashRegister,
        ]);
    }
}
