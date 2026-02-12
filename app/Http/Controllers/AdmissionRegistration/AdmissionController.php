<?php

namespace App\Http\Controllers\AdmissionRegistration;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\School;
use App\Models\Grade;
use Carbon\Carbon;
use App\Services\AdmissionRegistration\NationalIDService;
use App\Services\AdmissionRegistration\SubmissionService;
use App\Http\Requests\AdmissionRegistration\StoreSubmissionRequest;
use App\Http\Requests\AdmissionRegistration\UpdateSubmissionStatusRequest;
use App\Http\Requests\AdmissionRegistration\ImportSubmissionRequest;

class AdmissionController extends Controller
{
    protected $submissionService;

    public function __construct(SubmissionService $submissionService)
    {
        $this->submissionService = $submissionService;
    }

    public function store(StoreSubmissionRequest $request)
    {
        $data = $request->validated();
        $data['birth_certificate'] = $request->has('birth_certificate');

        Submission::create($data);

        return redirect('/students/submissions')->with('success', 'تم تقديم الطلب بنجاح');
    }

    public function review(Request $request, $id)
    {
        $submission = Submission::with(['school', 'grade'])->findOrFail($id);
        $return_status = $request->get('return_status');
        
        return view('AdmissionRegistration.admissions.review', compact('submission', 'return_status'));
    }

    public function updateStatus(UpdateSubmissionStatusRequest $request, $id)
    {
        $submission = Submission::findOrFail($id);
        $submission->update($request->validated());
        $submission->birth_certificate = $request->has('birth_certificate');
        $submission->save();

        $return_status = $request->get('return_status', $submission->status);

        return redirect('/students/submissions?status=' . $return_status)->with('success', 'تم تحديث بيانات الطلب بنجاح');
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()->can('submissions.delete'), 403);
        Submission::findOrFail($id)->delete();
        return back()->with('success', 'تم حذف الطلب');
    }

    public function export(Request $request)
    {
        abort_unless(auth()->user()->can('reports.export'), 403);
        $export = $this->submissionService->exportSubmissions($request->all());

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $export['filename'] . '"',
        ];

        return response()->stream($export['callback'], 200, $headers);
    }

    public function import(ImportSubmissionRequest $request)
    {
        abort_unless(auth()->user()->can('submissions.create'), 403);
        try {
            $result = $this->submissionService->importSubmissions($request->file('file'));
            
            $message = "تم استيراد " . $result['imported'] . " طلب بنجاح.";
            return redirect('/students/submissions')->with('success', $message)->withErrors($result['errors']);
        } catch (\Exception $e) {
            return back()->withErrors([$e->getMessage()]);
        }
    }
}
