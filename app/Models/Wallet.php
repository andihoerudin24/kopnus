<?php

namespace App\Models;

use App\TransactionType;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Wallet extends Model
{
    protected $table = 'wallets';

    protected $fillable = ['user_id', 'balance'];

    public function getBalance($userId)
    {
        return Cache::remember("wallet_balance_{$userId}", 3600, function () use ($userId) {
            $wallet = DB::table('wallets')->where('user_id', $userId)->first();
            if (!$wallet) {
                throw new Exception("Wallet not found.");
            }
            return (float) $wallet->balance;
        });
    }

    public function process($userId, $amount, $type)
    {
        return DB::transaction(function () use ($userId, $amount, $type) {
            $wallet = DB::table('wallets')->where('user_id', $userId)->lockForUpdate()->first();

            if (!$wallet) {
                throw new Exception("User has no wallet.");
            }

            if ($type === TransactionType::WITHDRAW && $wallet->balance < $amount) {
                throw new Exception("Your balance is insufficient");
            }

            $newBalance = $wallet->balance + (
                $type === TransactionType::DEPOSIT ? $amount : -$amount
            );

            DB::table('wallets')->where('user_id', $userId)->update([
                'balance' => $newBalance,
                'updated_at' => now()
            ]);

            $refId = ($type === TransactionType::DEPOSIT ? 'DEP-' : 'WD-') . strtoupper(Str::random(10));
            DB::table('transactions')->insert([
                'wallet_id' => $wallet->id,
                'type' => $type,
                'amount' => $amount,
                'balance_after' => $newBalance,
                'reference_id' => $refId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Cache::forget("wallet_balance_{$userId}");
            return [
                'balance' => $newBalance,
                'reference_id' => $refId
            ];
        });
    }


    public function getHistory($userId)
    {
        return Cache::remember("wallet_history_{$userId}", 600, function () use ($userId) {
            return DB::table('transactions')
                ->join('wallets', 'transactions.wallet_id', '=', 'wallets.id')
                ->where('wallets.user_id', $userId)
                ->select(
                    'transactions.reference_id',
                    'transactions.type',
                    'transactions.amount',
                    'transactions.balance_after',
                    'transactions.created_at'
                )
                ->orderBy('transactions.created_at', 'desc')
                ->get();
        });
    }
}
