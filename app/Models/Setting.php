<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'company_address',
        'company_city',
        'company_country',
        'company_phone',
        'company_email',
        'company_logo',

        'invoice_prefix',
        'invoice_start_number',
        'invoice_footer',
        'invoice_date_format',
        'invoice_include_logo',

        'receipt_prefix',
        'receipt_start_number',
        'receipt_footer',
        'receipt_date_format',
        'receipt_include_logo',
        'receipt_width_mm',

        'show_supplier_email',
        'show_supplier_phone',
        'show_warehouse_info',
        'show_qr_code',
        'show_notes',
        'qr_code_size',

        'currency_symbol',
        'tax_label',
        'discount_label',
    ];
}
