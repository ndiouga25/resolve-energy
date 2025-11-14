<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SaleTarget extends Model
{
    /** @use HasFactory<\Database\Factories\SaleTargetFactory> */
    use HasFactory;
    protected $table = 'sale_target';

    protected $primaryKey = 'id';
    /**

     * Indicates if the model's ID is auto-incrementing.

     */
    public $incrementing = true;

    /**

     * The attributes that are mass assignable.

     *

     * @var array

     */

    protected $fillable = ['amount_target','start_date','end_date','sale_agent_id'];
}
