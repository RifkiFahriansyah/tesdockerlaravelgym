<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    public function show(Request $request, Payment $payment): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && $payment->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengakses bukti pembayaran ini.');
        }

        if (! Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan di server.');
        }

        return Storage::disk('local')->response($payment->proof_path);
    }
}
