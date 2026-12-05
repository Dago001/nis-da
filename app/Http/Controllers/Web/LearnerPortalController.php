<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Examination;
use App\Models\Officer;
use Illuminate\Http\Request;

class LearnerPortalController extends Controller
{
    public function catalogue()
    {
        $courses = Course::with(['category', 'primaryInstructor'])->where('status', 'published')->paginate(12);
        return view('learner.catalogue', ['courses' => $courses]);
    }

    public function certificates()
    {
        $officer = Officer::where('service_number', '12345')->firstOrFail();
        $certificates = Certificate::with('course')->where('officer_id', $officer->id)->get();

        return view('learner.certificates', [
            'officer' => $officer,
            'certificates' => $certificates,
        ]);
    }

    public function examinations()
    {
        $officer = Officer::where('service_number', '12345')->firstOrFail();
        $examinations = Examination::where('status', 'active')->get();

        return view('learner.examinations', [
            'officer' => $officer,
            'examinations' => $examinations,
        ]);
    }
}
