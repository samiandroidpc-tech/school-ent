<?php

namespace App\Services\AdmissionRegistration;

use Carbon\Carbon;
use App\Models\Grade;

class NationalIDService
{
    /**
     * Extract birth date from Egyptian National ID
     */
    public function getBirthDateFromID(string $nationalId): ?string
    {
        $nationalId = preg_replace('/[^0-9]/', '', $nationalId);
        
        if (strlen($nationalId) !== 14) {
            return null;
        }

        $centuryPrefix = substr($nationalId, 0, 1);
        $century = ($centuryPrefix === '2') ? '19' : (($centuryPrefix === '3') ? '20' : null);
        
        if (!$century) {
            return null;
        }

        $year = $century . substr($nationalId, 1, 2);
        $month = substr($nationalId, 3, 2);
        $day = substr($nationalId, 5, 2);
        
        if (!checkdate((int)$month, (int)$day, (int)$year)) {
            return null;
        }

        return "{$year}-{$month}-{$day}";
    }

    /**
     * Calculate age details from birth date
     */
    public function calculateAgeDetails(?string $birthDate): array
    {
        if (!$birthDate) {
            return [
                'formatted' => 'غير معروف',
                'years' => 0,
                'months' => 0,
                'days' => 0
            ];
        }

        try {
            $birth = Carbon::parse($birthDate)->startOfDay();
            $now = Carbon::now()->startOfDay();
            
            // Reference date is NOW. We calculate age based on the current moment.
            $referenceDate = $now;
            
            if ($birth->gt($now)) {
                return [
                    'formatted' => 'تاريخ في المستقبل',
                    'years' => 0,
                    'months' => 0,
                    'days' => 0
                ];
            }

            // For display purposes, use current age
            $currentDiff = $now->diff($birth);
            
            // For grade suggestion, use floor age as of October 1st
            // This handles "4 to 5 minus a day" as exactly 4 years
            $admissionYears = (int)$birth->diffInYears($referenceDate);
            
            return [
                'formatted' => "{$currentDiff->y} سنة، و {$currentDiff->m} شهر، و {$currentDiff->d} يوم",
                'years' => $currentDiff->y,
                'months' => $currentDiff->m,
                'days' => $currentDiff->d,
                'admission_years' => $admissionYears,
                'reference_date' => $referenceDate->format('Y-m-d')
            ];
        } catch (\Exception $e) {
            return [
                'formatted' => 'تاريخ غير صالح',
                'years' => 0,
                'months' => 0,
                'days' => 0
            ];
        }
    }

    /**
     * Suggest appropriate grade based on age in years at admission time
     */
    public function suggestGradeId(int $years): ?int
    {
        $targetName = match($years) {
            4 => 'رياض الأطفال 1',
            5 => 'رياض الأطفال 2',
            6 => 'الصف الأول الابتدائي',
            7 => 'الصف الثاني الابتدائي',
            8 => 'الصف الثالث الابتدائي',
            9 => 'الصف الرابع الابتدائي',
            10 => 'الصف الخامس الابتدائي',
            11 => 'الصف السادس الابتدائي',
            12 => 'الصف الأول الإعدادي',
            13 => 'الصف الثاني الإعدادي',
            14 => 'الصف الثالث الإعدادي',
            15 => 'الصف الأول الثانوي',
            16 => 'الصف الثاني الثانوي',
            17 => 'الصف الثالث الثانوي',
            default => null
        };

        if ($targetName) {
            // Robust search handling common Arabic character variations
            $normalized = $this->normalizeArabic($targetName);
            
            return Grade::all()->first(function($grade) use ($normalized) {
                return $this->normalizeArabic($grade->name) === $normalized;
            })?->id;
        }

        return null;
    }

    /**
     * Normalize Arabic characters for robust matching
     */
    protected function normalizeArabic(string $str): string
    {
        $search = ['أ', 'إ', 'آ', 'ة', 'ى', ' '];
        $replace = ['ا', 'ا', 'ا', 'ه', 'ي', ''];
        return str_replace($search, $replace, $str);
    }
}
