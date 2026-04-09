<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Http\Requests\TransactionRequest;
use App\Models\Wallet;
use App\TransactionType;
use Symfony\Component\HttpFoundation\JsonResponse;

class WalletController extends Controller
{
    public function __construct(private Wallet $wallet) {}

    public function inquiry(InquiryRequest $request): JsonResponse
    {
        try {
            $balance = $this->wallet->getBalance($request->user_id);
            return response()->json([
                'status' => 'success',
                "message" => "success inquiry balance",
                'data' => ['balance' => (float) $balance]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 404);
        }
    }

    public function deposit(TransactionRequest $request): JsonResponse
    {
        try {
            $result = $this->wallet->process(userId: $request->user_id, amount: $request->amount, type: TransactionType::DEPOSIT);
            return response()->json([
                'status' => 'success',
                'message' => 'Success deposit',
                'data' => [
                    'balance' => $result['balance'],
                    'reference_id' => $result['reference_id']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses deposit',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function withdraw(TransactionRequest $request): JsonResponse
    {
        try {
           $result = $this->wallet->process(userId: $request->user_id, amount: $request->amount, type: TransactionType::WITHDRAW);
            return response()->json([
                'status' => 'success',
                'message' => 'Withdrawal successful',
                'data' => [
                    'balance' => $result['balance'],
                    'reference_id' => $result['reference_id']
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function history(InquiryRequest $request): JsonResponse
    {
        try {
            $history = $this->wallet->getHistory($request->user_id);
            return response()->json([
                'status' => 'success',
                'message' => 'Log transaction history',
                'data' => $history
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
