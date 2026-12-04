<?php
 
namespace App\Http\Controllers;
 
use App\Models\Application;
use App\Models\Course;
use Illuminate\Http\Request;
 
class ApplicationController extends Controller
{
    public function index()
    {
        $applications = auth()->user()->applications()->with('course')->latest()->get();
        return view('applications.index', compact('applications'));
    }
 
    public function create()
    {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'start_date' => 'required|date|after_or_equal:today',
            'payment_method' => 'required|string',
        ]);
 
        Application::create([
            'user_id' => auth()->user()->id,
            'course_id' => $request->course_id,
            'start_date' => $request->start_date,
            'payment_method' => $request->payment_method,
            'status' => 'Новая',
        ]);
 
        return redirect()->route('dashboard')->with('success', 'Заявка успешно отправлена на согласование!');
    }
 
    public function addReview(Request $request, Application $application)
    {
        $request->validate([
            'review' => 'required|string|max:1000',
        ]);
 
        $application->update([
            'review' => $request->review,
        ]);
 
        return back()->with('success', 'Отзыв успешно сохранен!');
    }
}