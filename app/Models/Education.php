<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'community_member_id', 'institution', 'degree', 'field',
        'start_year', 'end_year', 'is_current', 'description', 'sort_order',
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];

    public function member()
    {
        return $this->belongsTo(CommunityMember::class, 'community_member_id');
    }
}
