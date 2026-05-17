<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Modules\Payments\Pakasir\PakasirService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepositController extends Controller
{
    public function index()
    {
        $deposits = Transaction::where('user_id', auth()->id())->where('type','deposit')->latest()->paginate(10);
        return view('client.deposits.index', compact('deposits'));
    }

    public function create()
    {
        $presetAmounts = [10000, 25000, 50000, 100000, 250000, 500000];
        return view('client.deposits.create', compact('presetAmounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|integer|min:1000|max:10000000',
        ]);

        $user = auth()->user();
        $orderId = 'DEP-' . strtoupper(Str::random(8));

        $pakasir = new PakasirService();
        if (!$pakasir->isConfigured()) {
            return back()->with('error', __('messages.payment_not_configured'));
        }

        $result = $pakasir->createTransaction($orderId, $validated['amount'], 'qris');

        if (isset($result['payment'])) {
            $payment = $result['payment'];

            $transaction = Transaction::create([
                'transaction_id' => $orderId,
                'user_id' => $user->id,
                'type' => 'deposit',
                'payment_method' => 'qris',
                'payment_provider' => 'pakasir',
                'amount' => $payment['amount'] ?? $validated['amount'],
                'fee' => $payment['fee'] ?? 0,
                'total' => $payment['total_payment'] ?? $validated['amount'],
                'currency' => 'IDR',
                'status' => 'pending',
                'payment_data' => json_encode($result),
                'payment_number' => $payment['payment_number'] ?? null,
                'expired_at' => isset($payment['expired_at']) ? \Carbon\Carbon::parse($payment['expired_at']) : now()->addMinutes(30),
                'ip_address' => $request->ip(),
            ]);

            return redirect()->route('client.deposits.payment', $transaction);
        }

        return back()->with('error', $result['message'] ?? __('messages.payment_failed'));
    }

    public function payment(Transaction $transaction)
    {
        $this->authorize('view', $transaction);

        $pakasir = new PakasirService();
        $qrCode = null;

        if ($transaction->payment_number) {
            $qrCode = $pakasir->generateQrisImage($transaction->payment_number);
        }

        return view('client.deposits.payment', compact('transaction','qrCode'));
    }

    public function checkStatus(Transaction $transaction)
    {
        $this->authorize('view', $transaction);

        $pakasir = new PakasirService();
        $status = $pakasir->checkPaymentStatus($transaction->transaction_id, $transaction->amount);

        if ($status['status'] === 'completed' && !$transaction->isPaid()) {
            $pakasir->handleWebhook([
                'order_id' => $transaction->transaction_id,
                'status' => 'completed',
                'amount' => $transaction->amount,
                'completed_at' => now(),
            ]);
        }

        return response()->json($status);
    }
}
