<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'booking';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $dates = ['deleted_at'];

    public $fillable = [
        'bookingdate',
        'starttime',
        'endtime',
        'memberid',
        'courtid',
        'fee'
    ];

    protected $casts = [
        'id' => 'integer',
        'bookingdate' => 'date',
        'memberid' => 'integer',
        'courtid' => 'integer',
        'fee' => 'decimal:3'
    ];

    public static $rules = [
        'bookingdate' => 'nullable',
        'starttime' => 'nullable',
        'endtime' => 'nullable',
        'memberid' => 'nullable|integer',
        'courtid' => 'nullable|integer',
        'fee' => 'nullable|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    /**
     * A booking belongs to a member
     */
    public function member()
    {
        return $this->belongsTo(\App\Models\Member::class, 'memberid');
    }

    /**
     * A booking belongs to a court
     */
    public function court()
    {
        return $this->belongsTo(\App\Models\Court::class, 'courtid');
    }
}