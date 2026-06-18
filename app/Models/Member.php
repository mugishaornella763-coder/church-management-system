<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    protected $primaryKey = 'member_id';

    protected $fillable = [
        'name',
        'phone',
    ];

    /**
     * Get the donations for this member.
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'member_id', 'member_id');
    }

    /**
     * Get the total donations for this member.
     */
    public function getTotalDonationsAttribute(): float
    {
        return (float) $this->donations()->sum('amount');
    }
}
