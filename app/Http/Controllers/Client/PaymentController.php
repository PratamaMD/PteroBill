<?php
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Invoice,Transaction,Payment as PaymentModel};
use Modules\Payments\Pakasir\PakasirService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function payInvoice(Request $request, Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        if ($invoice->isPaid()) {
            return back()->with('error', __('messages.invoice_already_paid'));
        }

        $user = auth()->user();
        $orderId = 'INV-' . strtoupper(Str::random(8));

        $pakasir = new PakasirService();
        if (!$pakasir->isConfigured()) {
            return back()->with('error', __('messages.payment_not_configured'));
        }

        $result = $pakasir->createTransaction($orderId, $invoice->due_amount, 'qris');

        if (isset($result['payment'])) {
            $payment = $result['payment'];

            $transaction = Transaction::create([
                'transaction_id' => $orderId,
                'user_id' => $user->id,
                'invoice_id' => $invoice->id,
                'type' => 'payment',
                'payment_method' => 'qris',
                'payment_provider' => 'pakasir',
                'amount' => $invoice->due_amount,
                'fee' => $payment['fee'] ?? 0,
                'total' => $payment['total_payment'] ?? $invoice->due_amount,
                'currency' => $invoice->currency,
                'status' => 'pending',
                'payment_data' => json_encode($result),
                'payment_number' => $payment['payment_number'] ?? null,
                'expired_at' => isset($payment['expired_at']) ? \Carbon\Carbon::parse($payment['expired_at']) : now()->addMinutes(30),
                'ip_address' => $request->ip(),
            ]);

            return redirect()->route('client.payment.process', $transaction);
        }

        return back()->with('error', $result['message'] ?? __('messages.payment_failed'));
    }

    public function process(Transaction $transaction)
    {
        $this->authorize('view', $transaction);

        $pakasir = new PakasirService();
        $qrCode = null;

        if ($transaction->payment_number) {
            $qrCode = $pakasir->generateQrisImage($transaction->payment_number);
        }

        return view('client.payment.process', compact('transaction','qrCode'));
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

    public function history()
    {
        $payments = Transaction::where('user_id', auth()->id())
            ->whereIn('type', ['payment', 'deposit'])
            ->latest()
            ->paginate(10);
        return view('client.payment.history', compact('payments'));
    }
}
