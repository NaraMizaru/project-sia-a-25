<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'app_name',
        'address',
        'logo',
        'primary_color',
        'default_portion_price',
        'footer_text',
    ];
}
