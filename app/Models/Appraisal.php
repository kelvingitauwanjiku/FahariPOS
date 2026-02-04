<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appraisal extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'reviewer_id',
        'review_date',
        'period',
        'technical_skill',
        'communication',
        'teamwork',
        'reliability',
        'achievements',
        'areas_for_improvement',
        'final_score',
        'rating_label'
    ];

    /**
     * Get the employee being reviewed.
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    /**
     * Get the manager/user who performed the review.
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
