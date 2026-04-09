<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Models\Wallet;
use Symfony\Component\HttpFoundation\JsonResponse;

class WalletController extends Controller
{
    public function __construct(private Wallet $wallet){}

    public function inquiry(InquiryRequest $request): JsonResponse
    {
        $balance = $this->wallet->getBalance($request->user_id);
        dd($balance);
        try {
            $balance = $this->wallet->getBalance($request->user_id);
            dd($balance);
            return response()->json([
                'status' => 'success',
                //'data' => ['balance' => (float) $balance]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 404);
        }
    }
}
