<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        // Core info
        'first_name','middle_name','last_name','staff_code','designation',
        'department_id','supervisor_id','role_id','user_id','status',

        // Contact info
        'email','phone','address','city','state','country','postal_code',
        'emergency_contact_name','emergency_contact_phone','emergency_contact_relationship',

        // Personal info
        'dob','gender','marital_status','blood_group','national_id',
        'profile_picture','linkedin_profile','personal_website',

        // Employment info
        'hire_date','end_date','salary','work_email','work_phone',
        'employee_type','skills','notes',

        // Business card info
        'card_design_template','card_color','card_font','qr_code','business_card_generated_at',

        // Tracking
        'last_login_at','last_activity_at','login_ip',

        // Audit
        'created_by','updated_by'
    ];

    // -----------------
    // Relationships
    // -----------------

    // Department
    public function department(): BelongsTo {
        return $this->belongsTo(Department::class);
    }

    // Supervisor
    public function supervisor(): BelongsTo {
        return $this->belongsTo(Staff::class, 'supervisor_id');
    }

    // Subordinates
    public function subordinates(): HasMany {
        return $this->hasMany(Staff::class, 'supervisor_id');
    }

    // Role
    public function role(): BelongsTo {
        return $this->belongsTo(Role::class);
    }

    // Linked system user
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    // HRM Relationships
    public function attendance(): HasMany {
        return $this->hasMany(Attendance::class);
    }

    public function payroll(): HasMany {
        return $this->hasMany(Payroll::class);
    }

    public function leaves(): HasMany {
        return $this->hasMany(Leave::class);
    }

    // Audit
    public function createdBy(): BelongsTo {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
