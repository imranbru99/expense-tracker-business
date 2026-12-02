<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BizExpense extends Model
{
    protected $table = 'biz_expenses';

    protected $fillable = ['vendor', 'amount', 'category', 'has_receipt'];

    protected $casts = ['amount' => 'decimal:2', 'has_receipt' => 'boolean'];
}
