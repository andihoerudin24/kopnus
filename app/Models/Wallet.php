<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
}
