<?php

namespace App\Http\Controllers\SchoolManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Http\Requests\SchoolManagement\StoreSchoolRequest;
use App\Http\Requests\SchoolManagement\UpdateSchoolRequest;

class SchoolsController extends Controller
{
    /**
     * Export schools to an Excel-compatible HTML table stream.
     */
    public function export(Request $request)
    {
        abort_unless(auth()->user()->can('reports.export'), 403);

        $query = School::query();

        // Apply filters from request
        if (!empty($request->search)) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%')
                  ->orWhere('governorate', 'like', '%' . $request->search . '%');
            });
        }

        if (!empty($request->governorate)) {
            $query->where('governorate', 'like', '%' . $request->governorate . '%');
        }

        if (!empty($request->type) && $request->type !== 'all_grades') {
            $query->where('type', $request->type);
        }

        $schools = $query->get();
        $filename = 'schools_' . date('Y-m-d_H-i-s') . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function() use ($schools) {
            echo "\xEF\xBB\xBF";
            echo "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">";
            echo "<table border='1'>";
            echo "<tr><th>رقم الفرع</th><th>اسم الفرع</th><th>المحافظة</th><th>العنوان</th><th>المرحلة</th><th>الحالة</th><th>عدد الطلاب</th></tr>";

            foreach ($schools as $school) {
                echo "<tr>";
                echo "<td>#SCH-" . $school->id . "</td>";
                echo "<td>" . e($school->name) . "</td>";
                echo "<td>" . e($school->governorate ?: '-') . "</td>";
                echo "<td>" . e($school->address) . "</td>";
                echo "<td>" . e($this->getTypeLabel($school->type)) . "</td>";
                echo "<td>" . ($school->status === 'Active' ? 'نشط' : 'غير نشط') . "</td>";
                echo "<td>" . $school->students()->count() . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }, 200, $headers);
    }

    /**
     * Import schools from a CSV file.
     */
    public function import(Request $request)
    {
        abort_unless(auth()->user()->can('schools.create'), 403);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('file');
        $content = file_get_contents($file->getRealPath());

        // Handle BOM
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

        // Remove header row if present
        if (isset($data[0])) {
            $firstRowStr = implode(' ', $data[0]);
            if (str_contains($firstRowStr, 'رقم') || str_contains($firstRowStr, 'اسم') || str_contains($firstRowStr, 'SCH-')) {
                array_shift($data);
            }
        }

        $imported = 0;
        $errors = [];

        foreach ($data as $index => $row) {
            if (count($row) < 2) continue;

            $offset = (isset($row[0]) && str_contains($row[0], 'SCH-')) ? 1 : 0;
            $name = trim($row[0 + $offset] ?? '');
            $governorate = trim($row[1 + $offset] ?? '');
            $address = trim($row[2 + $offset] ?? '');
            $type = trim($row[3 + $offset] ?? '');

            if (empty($name) || empty($address)) {
                $errors[] = "Line " . ($index + 1) . ": School name and address are required";
                continue;
            }

            // Basic sanitization
            $name = strip_tags($name);
            $governorate = strip_tags($governorate);
            $address = strip_tags($address);
            $type = strip_tags($type);

            try {
                // Map type to system values
                $typeMapping = [
                    'مجمع' => 'all',
                    'رياض أطفال' => 'kindergarten',
                    'ابتدائي' => 'primary',
                    'إعدادي' => 'secondary',
                    'ثانوي' => 'high',
                ];

                $typeKey = 'all';
                foreach ($typeMapping as $key => $value) {
                    if (str_contains($type, $key)) {
                        $typeKey = $value;
                        break;
                    }
                }

                School::create([
                    'name' => $name,
                    'governorate' => $governorate,
                    'address' => $address,
                    'type' => $typeKey,
                    'status' => 'Active',
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "السطر " . ($index + 1) . ": حدث خطأ - " . $e->getMessage();
            }
        }

        $message = "تم استيراد " . $imported . " فرع بنجاح.";
        return redirect('/schools')->with('success', $message)->withErrors($errors);
    }

    /**
     * Get type label in Arabic.
     */
    private function getTypeLabel($type)
    {
        return match($type) {
            'primary' => 'ابتدائي',
            'secondary' => 'إعدادي',
            'high' => 'ثانوي',
            'all' => 'مجمع',
            'kindergarten' => 'رياض أطفال',
            default => 'غير محدد',
        };
    }

    public function create()
    {
        return view('SchoolManagement.schools.create');
    }

    public function store(StoreSchoolRequest $request)
    {
        School::create($request->validated());

        return redirect('/schools')->with('success', 'تم إضافة الفرع بنجاح');
    }

    public function edit($id)
    {
        $school = School::findOrFail($id);
        return view('SchoolManagement.schools.edit', compact('school'));
    }

    public function update(UpdateSchoolRequest $request, $id)
    {
        $school = School::findOrFail($id);
        $school->update($request->validated());

        return redirect('/schools')->with('success', 'تم تحديث الفرع بنجاح');
    }

    public function destroy($id)
    {
        $school = School::findOrFail($id);
        if ($school->submissions()->count() > 0) {
            return redirect('/schools')->with('error', 'لا يمكن حذف الفرع لأنه يحتوي على طلبات مقدمة');
        }
        $school->delete();
        return redirect('/schools')->with('success', 'تم حذف الفرع بنجاح');
    }
}
