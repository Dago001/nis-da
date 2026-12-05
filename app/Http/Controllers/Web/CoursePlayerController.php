<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Officer;
use Illuminate\Http\Request;

class CoursePlayerController extends Controller
{
    public function show(string $uuid, ?int $lessonId = null)
    {
        $course = Course::with(['sections.lessons', 'primaryInstructor', 'category'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        $allLessons = $course->sections->flatMap->lessons;
        $currentLesson = $lessonId
            ? $allLessons->firstWhere('id', $lessonId)
            : $allLessons->first();

        // Retrieve development officer
        $officer = Officer::where('service_number', '12345')->first();

        return view('courses.player', [
            'course' => $course,
            'currentLesson' => $currentLesson,
            'allLessons' => $allLessons,
            'officer' => $officer,
        ]);
    }
}
