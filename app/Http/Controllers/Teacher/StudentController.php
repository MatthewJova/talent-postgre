<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ProgressService;

class StudentController extends Controller
{
    public function index()
    {
        $query = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->withCount('taskAssignments');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('student_code', 'like', "%{$search}%")
                  ->orWhere('class_name', 'like', "%{$search}%");
            });
        }

        $studentsRaw = $query->orderBy('name')->paginate(12)->withQueryString();

        $studentIds = $studentsRaw->pluck('id')->toArray();
        $progressBatch = ProgressService::getProgressDataForStudents($studentIds);

        $students = $studentsRaw->setCollection(
            $studentsRaw->getCollection()->map(fn($student) => [
                'user' => $student,
                'progress' => $progressBatch[$student->id] ?? ['total' => 0, 'completed' => 0, 'percentage' => 0],
            ])
        );

        return view('teacher.students.index', compact('students'));
    }

    public function show(User $user)
    {
        $user->load('taskAssignments.task.category', 'taskAssignments.submission', 'expTransactions');

        $progressData = ProgressService::getProgressData($user);

        return view('teacher.students.show', compact('user', 'progressData'));
    }
}
