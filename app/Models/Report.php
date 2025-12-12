<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

   protected $fillable = [
    'title',
    'report_date',
    'file_path',
    'file_type',
    'user_id',
    'contract_id',
    'admin_id',
];

    protected $casts = [
        'report_date' => 'date',
    ];

    // Relationship to get the customer's info
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to get the contract's info
    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
    
    // Relationship to get the admin's info
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}