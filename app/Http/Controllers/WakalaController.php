<?php

namespace App\Http\Controllers;

use App\Models\WakalaProvider;
use App\Models\WakalaTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class WakalaController extends Controller
{
    public function index(Request $request)
    {

    $startingBankBalance = 5000000.00;

    // $bankBalances = [
    //     'NMB'  => $startingBankBalance - WakalaTransaction::where('transaction_type', 'float_topup')->where('float_provider', 'NMB')->sum('amount'),
    //     'CRDB' => $startingBankBalance - WakalaTransaction::where('transaction_type', 'float_topup')->where('float_provider', 'CRDB')->sum('amount'),
    //     'NBC'  => $startingBankBalance - WakalaTransaction::where('transaction_type', 'float_topup')->where('float_provider', 'NBC')->sum('amount'),
    // ];

    $query = WakalaTransaction::query();

    if ($request->has('filter')) {
        switch ($request->filter) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case 'last_yesterday':
                $query->whereDate('created_at', Carbon::today()->subDays(2));
                break;
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
                break;
            case 'last_month':
                $query->whereMonth('created_at', Carbon::now()->subMonth()->month)->whereYear('created_at', Carbon::now()->subMonth()->year);
                break;
            case 'custom':
                if ($request->has('start_date') && $request->has('end_date')) {
                    // startOfDay na endOfDay inasaidia kujumuisha miamala yote ya tarehe ya mwisho hadi saa 23:59:59
                    $start = Carbon::parse($request->start_date)->startOfDay();
                    $end = Carbon::parse($request->end_date)->endOfDay();
                    $query->whereBetween('created_at', [$start, $end]);
                }
                break;
        }
    }

    $transactions = $query->with('provider', 'user')->latest()->paginate(15);
    $providers = WakalaProvider::all();
    $totalCommission = $query->sum('expected_commission');

    return view('wakala.index', compact('transactions', 'providers', 'totalCommission'));

    }


    public function storeTransaction(Request $request)
    {

        $request->validate([
            'provider_id' => 'required|exists:wakala_providers,id',
            // 'transaction_id' => 'nullable|string|unique:wakala_transactions,transaction_id',
            'transaction_type' => 'required|in:deposit,withdraw,float_topup,cash_topup',
            // 'amount' => 'required|numeric|min:1',
            'expected_commission' => 'nullable|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $provider = WakalaProvider::findOrFail($request->provider_id);
        $amount = $request->amount;
        $cash_amount = $request->cash_amount;
        $type = $request->transaction_type;

        // Angalia usalama wa Float kabla ya kuweka amana (Deposit)
        if ($type === 'deposit' && $provider->current_float < $amount) {
            return redirect()->back()->with('error', 'Salio la Float la ' . $provider->name . ' halitoshi kufanya Deposit hii!');
        }

        // DATABASE TRANSACTION: Inahakikisha miamala yote inakamilika kwa pamoja au inafeli yote
        DB::transaction(function () use ($request, $provider, $amount, $type,$cash_amount) {

            // Rekodi muamala
            WakalaTransaction::create([
                'provider_id' => $request->provider_id,
                'transaction_id' => strtoupper($request->transaction_id),
                'transaction_type' => $type,
                'float_provider' => $request->float_provider ?? null,
                'amount' => $amount,
                'expected_commission' => $request->expected_commission ?? 0.00,
                'description' => $request->description,
                'user_id' => Auth::id() // Anayeweka muamala
            ]);

            // Kurekebisha Float na Cash zilizopo kulingana na aina ya muamala
            if ($type === 'deposit') {
                // Deposit: Float inapungua, lakini unapokea pesa taslimu (Cash inazidi)
                $provider->decrement('current_float', $amount);
                $provider->increment('current_cash', $amount);
            } elseif ($type === 'withdraw') {
                // Withdraw: Unatoa cash (Cash inapungua), lakini mtandao unakuongezea Float
                $provider->increment('current_float', $amount);
                $provider->decrement('current_cash', $amount);
            } elseif ($type === 'float_topup') {
                // Kuongeza mtaji mpya wa float kwenye mtandao husika
                $provider->increment('current_float', $amount);
            }elseif ($type === 'cash_topup') {

                // Kuongeza mtaji mpya wa float kwenye mtandao husika
                $provider->increment('current_cash', $cash_amount);
            }
        });

        return redirect()->route('wakala.index')->with('success', 'Muamala wa Uwakala umerekodiwa kikamilifu.');
    }
}
