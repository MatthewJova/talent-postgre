<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $teacher = Auth::user();
        $query = Task::where('created_by', $teacher->id)
            ->with('category:id,name')
            ->withCount('assignments')
            ->with('assignments.student:id,name');

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->input('category')) {
            $query->where('category_id', $category);
        }

        $tasks = $query->latest()->paginate(15)->withQueryString();
        $categories = Cache::remember('categories_list', 3600, fn() => Category::select('id', 'name')->get());

        $stats = [
            'total' => Task::where('created_by', $teacher->id)->count(),
            'published' => Task::where('created_by', $teacher->id)->where('status', 'published')->count(),
            'draft' => Task::where('created_by', $teacher->id)->where('status', 'draft')->count(),
            'total_students' => TaskAssignment::whereHas('task', fn($q) => $q->where('created_by', $teacher->id))->distinct('student_id')->count('student_id'),
        ];

        return view('teacher.tasks.index', compact('tasks', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = Cache::remember('categories_list', 3600, fn() => Category::select('id', 'name')->get());
        $students = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->select('id', 'name', 'student_code')
            ->get();

        return view('teacher.tasks.create', compact('categories', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'instructions' => ['nullable', 'string'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'deadline' => ['nullable', 'date'],
            'maximum_score' => ['required', 'integer', 'min:1'],
            'base_exp' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'status' => ['required', 'in:draft,published'],
            'students' => ['required', 'array', 'min:1'],
            'students.*' => ['exists:users,id'],
        ]);

        $teacher = Auth::user();

        $studentsIds = $validated['students'];
        unset($validated['students']);

        $validated['created_by'] = $teacher->id;

        $task = Task::create($validated);

        $assignmentData = [];
        foreach ($studentsIds as $studentId) {
            $assignmentData[] = [
                'task_id' => $task->id,
                'student_id' => $studentId,
                'assigned_by' => $teacher->id,
                'assigned_at' => now(),
                'deadline' => $task->deadline,
                'status' => 'assigned',
            ];
        }
        TaskAssignment::insert($assignmentData);

        $students = User::whereIn('id', $studentsIds)->get();
        $assignments = TaskAssignment::where('task_id', $task->id)
            ->whereIn('student_id', $studentsIds)
            ->get()
            ->keyBy('student_id');

        foreach ($students as $student) {
            $assignment = $assignments->get($student->id);
            if ($assignment) {
                NotificationService::create(
                    $student,
                    'New Task Assigned',
                    "You have been assigned a new task: \"{$task->title}\" by {$teacher->name}",
                    'task_assigned',
                    ['task_id' => $task->id, 'task_assignment_id' => $assignment->id]
                );
            }
        }

        return redirect()->route('teacher.tasks.index')->with('success', 'Task created and assigned successfully.');
    }

    public function show(Task $task)
    {
        if ($task->created_by !== Auth::id()) {
            abort(403, 'You are not authorized to view this task.');
        }

        $task->load([
            'category:id,name',
            'assignments.student:id,name',
            'assignments.submission:id,task_assignment_id,status',
            'comments.user:id,name',
            'comments.replies.user:id,name',
        ]);

        return view('teacher.tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        if ($task->created_by !== Auth::id()) {
            abort(403, 'You are not authorized to edit this task.');
        }

        $task->load('assignments:task_id,student_id');
        $categories = Cache::remember('categories_list', 3600, fn() => Category::select('id', 'name')->get());
        $students = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->select('id', 'name', 'student_code')
            ->get();

        return view('teacher.tasks.edit', compact('task', 'categories', 'students'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->created_by !== Auth::id()) {
            abort(403, 'You are not authorized to update this task.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'instructions' => ['nullable', 'string'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'deadline' => ['nullable', 'date'],
            'maximum_score' => ['required', 'integer', 'min:1'],
            'base_exp' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'status' => ['required', 'in:draft,published'],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ]);

        $teacher = Auth::user();

        $studentsIds = $validated['students'] ?? null;
        unset($validated['students']);

        $task->update($validated);

        TaskAssignment::where('task_id', $task->id)->update(['deadline' => $task->deadline]);

        if ($studentsIds !== null) {
            $existingAssignedIds = $task->assignments->pluck('student_id')->toArray();

            $toAdd = array_diff($studentsIds, $existingAssignedIds);
            $toRemove = array_diff($existingAssignedIds, $studentsIds);

            if (!empty($toAdd)) {
                $newAssignments = [];
                foreach ($toAdd as $studentId) {
                    $newAssignments[] = [
                        'task_id' => $task->id,
                        'student_id' => $studentId,
                        'assigned_by' => $teacher->id,
                        'assigned_at' => now(),
                        'deadline' => $task->deadline,
                        'status' => 'assigned',
                    ];
                }
                TaskAssignment::insert($newAssignments);

                $newStudents = User::whereIn('id', $toAdd)->get();
                $newAssignmentsMap = TaskAssignment::where('task_id', $task->id)
                    ->whereIn('student_id', $toAdd)
                    ->get()
                    ->keyBy('student_id');

                foreach ($newStudents as $student) {
                    $assignment = $newAssignmentsMap->get($student->id);
                    if ($assignment) {
                        NotificationService::create(
                            $student,
                            'New Task Assigned',
                            "You have been assigned a new task: \"{$task->title}\" by {$teacher->name}",
                            'task_assigned',
                            ['task_id' => $task->id, 'task_assignment_id' => $assignment->id]
                        );
                    }
                }
            }

            if (!empty($toRemove)) {
                TaskAssignment::where('task_id', $task->id)
                    ->whereIn('student_id', $toRemove)
                    ->delete();
            }
        }

        return redirect()->route('teacher.tasks.show', $task)->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        if ($task->created_by !== Auth::id()) {
            abort(403, 'You are not authorized to delete this task.');
        }

        $task->delete();

        return redirect()->route('teacher.tasks.index')->with('success', 'Task deleted successfully.');
    }
}
