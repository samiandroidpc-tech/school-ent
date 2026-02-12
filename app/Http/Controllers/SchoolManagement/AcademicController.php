<?php

namespace App\Http\Controllers\SchoolManagement;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Grade;
use App\Http\Requests\SchoolManagement\StoreGradeRequest;
use App\Http\Requests\SchoolManagement\UpdateGradeRequest;

class AcademicController extends Controller
{
    public function index()
    {
        // Data is handled by GradesIndex Livewire component
        return view('SchoolManagement.grades.index');
    }

    public function create()
    {
        return view('SchoolManagement.grades.create');
    }

    public function store(StoreGradeRequest $request)
    {
        Grade::create($request->validated());

        return redirect('/students/semesters')->with('success', 'تم إضافة المرحلة الدراسية بنجاح');
    }

    public function edit($id)
    {
        $grade = Grade::findOrFail($id);
        return view('SchoolManagement.grades.edit', compact('grade'));
    }

    public function update(UpdateGradeRequest $request, $id)
    {
        $grade = Grade::findOrFail($id);
        $grade->update($request->validated());

        return redirect('/students/semesters')->with('success', 'تم تحديث المرحلة الدراسية بنجاح');
    }

    public function destroy($id)
    {
        try {
            Grade::findOrFail($id)->delete();
            return redirect('/students/semesters')->with('success', 'تم حذف المرحلة الدراسية بنجاح');
        } catch (\Exception $e) {
            return redirect('/students/semesters')->with('error', 'لا يمكن حذف المرحلة لأنها مرتبطة ببيانات أخرى');
        }
    }
}
