<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Services\AdmissionRegistration\NationalIDService;
use Carbon\Carbon;

class Submission extends Model
{
    use HasFactory;

    protected $with = ['school', 'grade'];

    protected $fillable = [
        'student_name',
        'national_id',
        'school_id',
        'grade_id',
        'birth_date',
        'father_name',
        'father_national_id',
        'father_phone',
        'email',
        'status',
        'payment_status',
        'submission_stage',
        'submission_date',
        'birth_certificate_path',
        'national_id_path',
        'excel_file_path',
        'notes',
        'birth_certificate',
        'student_interview_result',
        'father_interview_result',
    ];

    // Relations
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    // Scopes
    public function scopeOfStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('student_name', 'like', '%' . $search . '%')
                    ->orWhere('national_id', 'like', '%' . $search . '%');
            });
        })->when($filters['school_id'] ?? null, function ($query, $schoolId) {
            $query->where('school_id', $schoolId);
        })->when($filters['grade_id'] ?? null, function ($query, $gradeId) {
            $query->where('grade_id', $gradeId);
        })->when($filters['submission_stage'] ?? null, function ($query, $stage) {
            $query->where('submission_stage', $stage);
        })->when($filters['payment_status'] ?? null, function ($query, $payment_status) {
            $query->where('payment_status', $payment_status);
        })->when($filters['from_date'] ?? null, function ($query, $fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        })->when($filters['to_date'] ?? null, function ($query, $toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        });
    }

    // Accessors
    public function getSubmissionStageLabelAttribute()
    {
        return match($this->submission_stage) {
            'stage_1' => 'مرحلة أولى',
            'stage_2' => 'مرحلة ثانية',
            'stage_3' => 'مرحلة ثالثة',
            default => $this->submission_stage,
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            're-interview' => 'إعادة مقابلة',
            'waiting' => 'قائمة الانتظار',
            'interview' => 'المقابلات',
            'review' => 'المراجعة',
            'accreditation' => 'الاعتماد',
            'accepted' => 'مقبول',
            'rejected' => 'استنفاذ المحاولات',
            default => $this->status,
        };
    }

    public function getPaymentStatusLabelAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'لم يتم التحصيل',
            'paid' => 'تم التحصيل',
            default => $this->payment_status,
        };
    }

    public function getPaymentStatusBadgeClassAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'bg-rose-100 text-rose-700',
            'paid' => 'bg-emerald-100 text-emerald-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getAgeTextAttribute()
    {
        $service = new NationalIDService();
        $ageData = $service->calculateAgeDetails($this->national_id ? $service->getBirthDateFromID($this->national_id) : $this->birth_date);
        return $ageData['formatted'];
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            're-interview' => 'bg-cyan-100 text-cyan-700',
            'waiting' => 'bg-amber-100 text-amber-700',
            'interview' => 'bg-blue-100 text-blue-700',
            'review' => 'bg-purple-100 text-purple-700',
            'accreditation' => 'bg-indigo-100 text-indigo-700',
            'accepted' => 'bg-emerald-100 text-emerald-700',
            'rejected' => 'bg-rose-100 text-rose-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
