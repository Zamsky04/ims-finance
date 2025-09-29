<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $primaryKey = 'kontrak_no';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kontrak_no', 'client_name', 'otr', 'dp_pct',
        'tenor_months', 'rate_annual', 'start_date', 'monthly_amount'
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class, 'kontrak_no', 'kontrak_no')->orderBy('installment_no');
    }
}
