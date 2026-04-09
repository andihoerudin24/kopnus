<?php

namespace App;

enum TransactionType: string
{
    case DEPOSIT = "deposit";
    case WITHDRAW = "withdraw";
}
