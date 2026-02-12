<?php

namespace App\Services\AdmissionRegistration;

use App\Models\Submission;
use App\Models\School;
use App\Models\Grade;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SubmissionService
{
    /**
     * Export submissions to an Excel-compatible HTML table stream.
     */
    public function exportSubmissions($filters)
    {
        $query = Submission::filter($filters);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $submissions = $query->get();
        $filename = 'submissions_' . date('Y-m-d_H-i-s') . '.xls';

        return [
            'filename' => $filename,
            'callback' => function() use ($submissions) {
                echo "\xEF\xBB\xBF";
                echo "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">";
                echo "<table border='1'>";
                echo "<tr><th>رقم الطلب</th><th>اسم الطالب</th><th>رقم الهوية</th><th>المرحلة الدراسية</th><th>مرحلة التقديم</th><th>الفرع</th><th>تاريخ التقديم</th><th>الحالة</th><th>اسم الأب</th><th>رقم قومي الأب</th><th>هاتف الأب</th><th>البريد الإلكتروني</th><th>شهادة الميلاد</th><th>الملاحظات</th><th>درجة مقابلة الطالب</th><th>درجة مقابلة الأب</th></tr>";

                foreach ($submissions as $submission) {
                    echo "<tr>";
                    echo "<td>#ADM-" . (2400 + $submission->id) . "</td>";
                    echo "<td>" . e($submission->student_name) . "</td>";
                    echo "<td>" . e($submission->national_id) . "</td>";
                    echo "<td>" . e($submission->grade->name ?? '-') . "</td>";
                    echo "<td>" . e($submission->submission_stage_label) . "</td>";
                    echo "<td>" . e($submission->school->name ?? '-') . "</td>";
                    echo "<td>" . $submission->created_at->format('Y-m-d') . "</td>";
                    echo "<td>" . e($submission->status_label) . "</td>";
                    echo "<td>" . e($submission->father_name) . "</td>";
                    echo "<td>" . e($submission->father_national_id) . "</td>";
                    echo "<td>" . e($submission->father_phone) . "</td>";
                    echo "<td>" . e($submission->email) . "</td>";
                    echo "<td>" . ($submission->birth_certificate ? 'نعم' : 'لا') . "</td>";
                    echo "<td>" . e($submission->notes) . "</td>";
                    echo "<td>" . e($submission->student_interview_result) . "</td>";
                    echo "<td>" . e($submission->father_interview_result) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
        ];
    }

    /**
     * Import submissions from a CSV file.
     */
    public function importSubmissions($file)
    {
        $content = file_get_contents($file->getRealPath());

        if (str_starts_with($content, "PK\x03\x04") || str_starts_with($content, "\xD0\xCF\x11\xE0")) {
            throw new \Exception('الملف المرفوع هو ملف إكسيل ثنائي. يرجى فتح الملف في إكسيل واختيار "Save As" ثم اختيار الصيغة "CSV (Comma delimited)" وإعادة رفعه.');
        }

        $bom3 = substr($content, 0, 3);
        if ($bom3 === "\xEF\xBB\xBF") {
            $content = substr($content, 3);
        }

        $data = [];
        $lines = explode("\n", str_replace("\r", "", $content));
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $data[] = str_getcsv($line, ",");
        }

        if (isset($data[0])) {
            $firstRowStr = implode(' ', $data[0]);
            if (str_contains($firstRowStr, 'رقم') || str_contains($firstRowStr, 'اسم') || str_contains($firstRowStr, 'ADM-')) {
                array_shift($data);
            }
        }

        $imported = 0;
        $errors = [];

        // Pre-fetch schools and grades to avoid queries inside the loop
        $allSchools = School::all();
        $allGrades = Grade::all();

        foreach ($data as $index => $row) {
            if (count($row) < 2) continue;

            $offset = (isset($row[0]) && str_contains($row[0], 'ADM-')) ? 1 : 0;
            $student_name = trim($row[0 + $offset] ?? '');
            $national_id = trim($row[1 + $offset] ?? '');
            
            if (empty($student_name) || empty($national_id)) continue;

            // Basic Sanitization: Strip any tags just in case
            $student_name = strip_tags($student_name);
            $national_id = strip_tags($national_id);

            if (Submission::where('national_id', $national_id)->exists()) {
                $errors[] = "السطر " . ($index + 1) . ": رقم الهوية ($national_id) موجود بالفعل لـ ($student_name)";
                continue;
            }

            try {
                $grade_name = strip_tags(trim($row[2 + $offset] ?? ''));
                $stage_name = strip_tags(trim($row[3 + $offset] ?? '')); 
                $school_name = strip_tags(trim($row[4 + $offset] ?? ''));
                
                $school = $allSchools->first(fn($s) => str_contains($s->name, $school_name));
                $grade = $allGrades->first(fn($g) => str_contains($g->name, $grade_name));

                if (!$school || !$grade) {
                    $errors[] = "السطر " . ($index + 1) . ": (المدرسة: $school_name) أو (الصف: $grade_name) غير موجود في النظام.";
                    continue;
                }

                $stage_key = 'stage_1';
                if (str_contains($stage_name, 'ثانية')) $stage_key = 'stage_2';
                elseif (str_contains($stage_name, 'ثالثة')) $stage_key = 'stage_3';

                Submission::create([
                    'student_name' => $student_name,
                    'national_id' => $national_id,
                    'grade_id' => $grade->id,
                    'submission_stage' => $stage_key,
                    'school_id' => $school->id,
                    'birth_date' => $this->parseDate(trim($row[5 + $offset] ?? null)),
                    'status' => 'waiting',
                    'father_name' => strip_tags(trim($row[6 + $offset] ?? '')),
                    'father_national_id' => strip_tags(trim($row[7 + $offset] ?? '')),
                    'father_phone' => strip_tags(trim($row[8 + $offset] ?? '')),
                    'email' => strip_tags(trim($row[9 + $offset] ?? null)),
                    'birth_certificate' => (trim($row[10 + $offset] ?? '')) === 'نعم' ? true : false,
                    'notes' => strip_tags(trim($row[11 + $offset] ?? null)),
                    'student_interview_result' => is_numeric($row[12 + $offset] ?? null) ? (int)$row[12 + $offset] : null,
                    'father_interview_result' => is_numeric($row[13 + $offset] ?? null) ? (int)$row[13 + $offset] : null,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "السطر " . ($index + 1) . ": حدث خطأ غير متوقع.";
                Log::error('Import Error: ' . $e->getMessage());
            }
        }

        return [
            'imported' => $imported,
            'errors' => $errors
        ];
    }

    /**
     * Parse date from various formats.
     */
    private function parseDate($date)
    {
        if (empty($date)) return now()->format('Y-m-d');
        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return now()->format('Y-m-d');
        }
    }
}
