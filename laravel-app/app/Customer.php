<?php
namespace App;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model 
{
    protected $fillable=[
        'name',
        'email',
        'phone',
        'customer_number',
        'tax_id',
        'fiscal_name',
        'fiscal_address',
        'fiscal_regime',
        'fiscal_zip_code'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}