<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseSection;
use App\Models\Examination;
use App\Models\ExaminationAttempt;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InstructorDashboardController extends Controller
{
    public function index()
    {
        $courses = Course::with(['category', 'sections.lessons'])->get();
        $totalStudentsEnrolled = 120; // Demo aggregate
        $pendingGrading = ExaminationAttempt::where('status', 'submitted')->count();

        return view('instructor.dashboard', [
            'courses' => $courses,
            'totalStudentsEnrolled' => $totalStudentsEnrolled,
            'pendingGrading' => $pendingGrading,
        ]);
    }

    public function createCourse(Request $request)
    {
        $categories = CourseCategory::all();
        return view('instructor.courses.create', ['categories' => $categories]);
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'course_code' => ['required', 'string', 'unique:courses,course_code'],
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:course_categories,id'],
            'difficulty' => ['required', 'string', 'in:beginner,intermediate,advanced'],
            'estimated_duration_hours' => ['required', 'numeric', 'min:0.5'],
            'short_description' => ['required', 'string'],
            'description' => ['required', 'string'],
        ]);

        $course = Course::create([
            'uuid' => (string) Str::uuid(),
            'course_code' => $validated['course_code'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'category_id' => $validated['category_id'],
            'difficulty' => $validated['difficulty'],
            'estimated_duration_hours' => $validated['estimated_duration_hours'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'primary_instructor_id' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);

        // Add Default Module Section
        $section = CourseSection::create([
            'course_id' => $course->id,
            'title' => 'Module 1: Introduction & Foundations',
            'sort_order' => 1,
        ]);

        Lesson::create([
            'section_id' => $section->id,
            'title' => 'Lesson 1.1: Video Overview',
            'type' => 'video',
            'content' => 'Overview video briefing.',
            'video_url' => 'https://vjs.zencdn.net/v/oceans.mp4',
            'duration_minutes' => 15,
            'sort_order' => 1,
        ]);

        return redirect()->route('instructor.dashboard')->with('success', 'Course created and published successfully.');
    }

    public function gradingQueue()
    {
        $attempts = ExaminationAttempt::with(['examination', 'officer.rank'])->where('status', 'submitted')->get();
        return view('instructor.grading.index', ['attempts' => $attempts]);
    }
}
