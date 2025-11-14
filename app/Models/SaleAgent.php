<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SaleAgent extends Model
{
    /** @use HasFactory<\Database\Factories\SaleAgentFactory> */
    use HasFactory;
    //
    protected $table = 'sale_agent';

    protected $primaryKey = 'id';
     /**

      * Indicates if the model's ID is auto-incrementing.

      */
    public $incrementing = true;

}
