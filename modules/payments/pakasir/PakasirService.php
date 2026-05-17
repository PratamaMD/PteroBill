<?php

namespace Modules\Payments\Pakasir;

use App\Models\Transaction;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PakasirService
{
    protected $baseUrl = 'https://app.pakasir.com/api';
    protected $apiKey;
    protected $project;

    public function __construct()
    {
        $this->apiKey = \App\Models\Setting::get('pakasir_api_key');
        $this->project = \App\Models\Setting::get('pakasir_project');
    }

    public function isConfigured()
    {
        return !empty($this->apiKey) && !empty($this->project);
    }

    public function getApiKey()
    {
        return $this->apiKey;
    }

    public function getProject()
    {
        return $this->project;
    }

    public function createTransaction($orderId, $amount, $method = 'qris')
    {
        if (!$this->isConfigured()) {
            return ['error' => true, 'message' => 'Pakasir payment gateway is not configured'];
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/transactioncreate/' . $method, [
                'project' => $this->project,
                'order_id' => $orderId,
                'amount' => (int) $amount,
                'api_key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Pakasir Transaction Created', ['order_id' => $orderId, 'response' => $data]);
                return $data;
            }

            Log::error('Pakasir Create Transaction Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'order_id' => $orderId,
            ]);

            return ['error' => true, 'status' => $response->status(), 'message' => $response->body()];
        } catch (\Exception $e) {
            Log::error('Pakasir Create Transaction Exception', ['message' => $e->getMessage()]);
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    public function getTransactionDetail($orderId, $amount)
    {
        if (!$this->isConfigured()) {
            return ['error' => true, 'message' => 'Pakasir payment gateway is not configured'];
        }

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/transactiondetail', [
                'project' => $this->project,
                'amount' => (int) $amount,
                'order_id' => $orderId,
                'api_key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Pakasir Transaction Detail Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'order_id' => $orderId,
            ]);

            return ['error' => true, 'status' => $response->status(), 'message' => $response->body()];
        } catch (\Exception $e) {
            Log::error('Pakasir Transaction Detail Exception', ['message' => $e->getMessage()]);
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    public function cancelTransaction($orderId, $amount)
    {
        if (!$this->isConfigured()) {
            return ['error' => true, 'message' => 'Pakasir payment gateway is not configured'];
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/transactioncancel', [
                'project' => $this->project,
                'order_id' => $orderId,
                'amount' => (int) $amount,
                'api_key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Pakasir Cancel Transaction Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'order_id' => $orderId,
            ]);

            return ['error' => true, 'status' => $response->status(), 'message' => $response->body()];
        } catch (\Exception $e) {
            Log::error('Pakasir Cancel Transaction Exception', ['message' => $e->getMessage()]);
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    public function checkPaymentStatus($orderId, $amount)
    {
        $result = $this->getTransactionDetail($orderId, $amount);

        if (isset($result['error']) && $result['error']) {
            return ['status' => 'error', 'message' => $result['message'] ?? 'Unknown error'];
        }

        if (isset($result['transaction'])) {
            $transaction = $result['transaction'];
            return [
                'status' => $transaction['status'],
                'amount' => $transaction['amount'],
                'order_id' => $transaction['order_id'],
                'payment_method' => $transaction['payment_method'],
                'completed_at' => $transaction['completed_at'] ?? null,
                'project' => $transaction['project'],
            ];
        }

        return ['status' => 'not_found', 'message' => 'Transaction not found'];
    }

    public function handleWebhook($data)
    {
        Log::info('Pakasir Webhook Received', $data);

        if (!isset($data['order_id']) || !isset($data['status'])) {
            Log::error('Pakasir Webhook: Invalid payload');
            return ['error' => true, 'message' => 'Invalid payload'];
        }

        $transaction = Transaction::where('transaction_id', $data['order_id'])->first();

        if (!$transaction) {
            Log::error('Pakasir Webhook: Transaction not found', ['order_id' => $data['order_id']]);
            return ['error' => true, 'message' => 'Transaction not found'];
        }

        if ($data['status'] === 'completed') {
            $this->processSuccessfulPayment($transaction, $data);
        } else {
            $transaction->update(['status' => $data['status']]);
        }

        return ['success' => true, 'message' => 'Webhook processed'];
    }

    protected function processSuccessfulPayment(Transaction $transaction, $data)
    {
        $transaction->update([
            'status' => 'completed',
            'paid_at' => $data['completed_at'] ?? now(),
            'payment_data' => json_encode($data),
        ]);

        if ($transaction->invoice_id) {
            $invoice = Invoice::find($transaction->invoice_id);
            if ($invoice) {
                $invoice->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'paid_amount' => $transaction->total,
                    'payment_method' => $transaction->payment_method,
                ]);

                // Activate server if applicable
                if ($invoice->server_id) {
                    $server = \App\Models\Server::find($invoice->server_id);
                    if ($server && $server->status === 'suspended') {
                        $pteroService = new \App\Services\PterodactylService();
                        $pteroService->unsuspendServer($server->pterodactyl_id);
                        $server->update([
                            'status' => 'active',
                            'is_suspended' => false,
                            'expires_at' => now()->addMonth(),
                        ]);
                    }
                }
            }
        }

        // Add to user balance if deposit
        if ($transaction->type === 'deposit') {
            $user = $transaction->user;
            if ($user) {
                $user->balance += $transaction->amount;
                $user->save();
            }
        }

        \App\Models\ActivityLog::log('payment', 'payment_completed', 
            'Payment completed for transaction ' . $transaction->transaction_id, $data);

        Log::info('Pakasir Payment Processed Successfully', [
            'transaction_id' => $transaction->transaction_id,
            'invoice_id' => $transaction->invoice_id,
        ]);
    }

    public function generateQrisImage($paymentNumber)
    {
        try {
            $qrCode = new \Endroid\QrCode\QrCode($paymentNumber);
            $writer = new \Endroid\QrCode\Writer\PngWriter();
            $result = $writer->write($qrCode);
            return $result->getDataUri();
        } catch (\Exception $e) {
            Log::error('QR Code Generation Error', ['message' => $e->getMessage()]);
            return null;
        }
    }
}