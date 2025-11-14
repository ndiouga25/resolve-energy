<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    /** @use HasFactory<\Database\Factories\SaleFactory> */
    use HasFactory;
    protected $table = 'sale';

    protected $primaryKey = 'id';
    /**

     * Indicates if the model's ID is auto-incrementing.

     */
    public $incrementing = true;
}
