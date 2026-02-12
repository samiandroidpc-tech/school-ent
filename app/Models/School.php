<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'governorate',
        'type',
        'status',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%')
                    ->orWhere('governorate', 'like', '%' . $search . '%');
            });
        })->when($filters['governorate'] ?? null, function ($query, $governorate) {
            $query->where('governorate', $governorate);
        })->when($filters['type'] ?? null, function ($query, $type) {
            if ($type !== 'all_grades') {
                $query->where('type', $type);
            }
        });
    }
}
