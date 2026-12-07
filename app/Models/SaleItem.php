<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $table = 'sale_items';
    protected $primaryKey = 'sale_item_id';
    public $timestamps = true;

    protected $fillable = [
        'sale_id',
        'item_id',
        'item_name',
        'hsn_code',
        'qty',
        'unit',
        'new_mrp',
        'old_mrp',
        'rate',
        'discount_percent',
        'discount_amount',
        'taxable_amount',
        'gst_percent',
        'cgst_percent',
        'sgst_percent',
        'igst_percent',
        'cess_percent',
        'line_total'
    ];

    public function sale()
    {
        return $this->belongsTo(SalesModel::class,'sale_id','sale_id');
    }
}