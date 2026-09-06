<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Category;
use App\Models\Evaluation;
use App\Models\StudentAchievement;
use App\Models\StudentExpTransaction;
use App\Models\Submission;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('email', 'teacher@talentit.test')->first();
        $ahmad = User::where('email', 'student1@talentit.test')->first();
        $budi = User::where('email', 'student2@talentit.test')->first();
        $citra = User::where('email', 'student3@talentit.test')->first();
        $dimas = User::where('email', 'student4@talentit.test')->first();
        $eka = User::where('email', 'student5@talentit.test')->first();

        $webDev = Category::where('name', 'Web Development')->first();
        $database = Category::where('name', 'Database')->first();
        $uiux = Category::where('name', 'UI/UX Design')->first();
        $programming = Category::where('name', 'Programming')->first();

        // Create tasks
        $portfolioTask = Task::firstOrCreate(
            ['title' => 'Portfolio Website'],
            [
                'description' => 'Build a personal portfolio website showcasing your skills and projects.',
                'instructions' => 'Create a responsive portfolio website using HTML, CSS, and JavaScript. Include sections for About, Skills, Projects, and Contact.',
                'difficulty' => 'easy',
                'maximum_score' => 100,
                'base_exp' => 100,
                'status' => 'published',
                'category_id' => $webDev->id,
                'created_by' => $teacher->id,
                'deadline' => Carbon::now()->addDays(14),
            ]
        );

        $todoTask = Task::firstOrCreate(
            ['title' => 'Todo List App'],
            [
                'description' => 'Build a responsive todo list application.',
                'instructions' => 'Create a todo list app with add, edit, delete, and mark complete functionality. Use localStorage for persistence.',
                'difficulty' => 'medium',
                'maximum_score' => 100,
                'base_exp' => 150,
                'status' => 'published',
                'category_id' => $webDev->id,
                'created_by' => $teacher->id,
                'deadline' => Carbon::now()->addDays(14),
            ]
        );

        $databaseTask = Task::firstOrCreate(
            ['title' => 'Database Design'],
            [
                'description' => 'Design a database schema for a school management system.',
                'instructions' => 'Create an ERD and implement the database schema for a school management system with students, teachers, classes, and grades.',
                'difficulty' => 'hard',
                'maximum_score' => 100,
                'base_exp' => 200,
                'status' => 'published',
                'category_id' => $database->id,
                'created_by' => $teacher->id,
                'deadline' => Carbon::now()->addDays(14),
            ]
        );

        $mobileTask = Task::firstOrCreate(
            ['title' => 'Mobile UI Mockup'],
            [
                'description' => 'Create mobile UI mockups for a food delivery app.',
                'instructions' => 'Design UI mockups for a food delivery app including home, menu, cart, and checkout screens.',
                'difficulty' => 'medium',
                'maximum_score' => 80,
                'base_exp' => 120,
                'status' => 'published',
                'category_id' => $uiux->id,
                'created_by' => $teacher->id,
                'deadline' => Carbon::now()->addDays(14),
            ]
        );

        $apiTask = Task::firstOrCreate(
            ['title' => 'API Integration'],
            [
                'description' => 'Integrate REST API into a web application.',
                'instructions' => 'Build a web application that fetches and displays data from a public REST API. Implement CRUD operations.',
                'difficulty' => 'hard',
                'maximum_score' => 100,
                'base_exp' => 250,
                'status' => 'published',
                'category_id' => $programming->id,
                'created_by' => $teacher->id,
                'deadline' => Carbon::now()->addDays(14),
            ]
        );

        // Create task assignments
        $ahmadPortfolio = TaskAssignment::firstOrCreate(
            ['task_id' => $portfolioTask->id, 'student_id' => $ahmad->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $ahmadTodo = TaskAssignment::firstOrCreate(
            ['task_id' => $todoTask->id, 'student_id' => $ahmad->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $budiPortfolio = TaskAssignment::firstOrCreate(
            ['task_id' => $portfolioTask->id, 'student_id' => $budi->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $budiDatabase = TaskAssignment::firstOrCreate(
            ['task_id' => $databaseTask->id, 'student_id' => $budi->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $citraTodo = TaskAssignment::firstOrCreate(
            ['task_id' => $todoTask->id, 'student_id' => $citra->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $citraMobile = TaskAssignment::firstOrCreate(
            ['task_id' => $mobileTask->id, 'student_id' => $citra->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $dimasDatabase = TaskAssignment::firstOrCreate(
            ['task_id' => $databaseTask->id, 'student_id' => $dimas->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $dimasApi = TaskAssignment::firstOrCreate(
            ['task_id' => $apiTask->id, 'student_id' => $dimas->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $ekaMobile = TaskAssignment::firstOrCreate(
            ['task_id' => $mobileTask->id, 'student_id' => $eka->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        $ekaPortfolio = TaskAssignment::firstOrCreate(
            ['task_id' => $portfolioTask->id, 'student_id' => $eka->id],
            [
                'assigned_by' => $teacher->id,
                'assigned_at' => Carbon::now()->subDays(5),
                'deadline' => Carbon::now()->addDays(9),
                'status' => 'assigned',
            ]
        );

        // Create submissions
        $ahmadSubmission = Submission::firstOrCreate(
            ['task_assignment_id' => $ahmadPortfolio->id],
            [
                'student_id' => $ahmad->id,
                'description' => 'Here is my portfolio website built with HTML, CSS, and JavaScript.',
                'project_url' => 'https://github.com/ahmad/portfolio',
                'status' => 'approved',
                'submitted_at' => Carbon::now()->subDays(2),
            ]
        );

        $budiSubmission = Submission::firstOrCreate(
            ['task_assignment_id' => $budiPortfolio->id],
            [
                'student_id' => $budi->id,
                'description' => 'My portfolio website with responsive design.',
                'project_url' => 'https://github.com/budi/portfolio',
                'status' => 'pending',
                'submitted_at' => Carbon::now()->subDays(1),
            ]
        );

        $citraSubmission = Submission::firstOrCreate(
            ['task_assignment_id' => $citraTodo->id],
            [
                'student_id' => $citra->id,
                'description' => 'A fully functional todo list app with localStorage.',
                'project_url' => 'https://github.com/citra/todo-app',
                'status' => 'approved',
                'submitted_at' => Carbon::now()->subDays(1),
            ]
        );

        // Update completed assignments
        $ahmadPortfolio->update(['status' => 'completed']);
        $citraTodo->update(['status' => 'completed']);

        // Create evaluations
        $ahmadEvaluation = Evaluation::firstOrCreate(
            ['submission_id' => $ahmadSubmission->id],
            [
                'teacher_id' => $teacher->id,
                'score' => 85,
                'feedback' => 'Great work! Your portfolio looks professional and is well-organized.',
                'exp_awarded' => 85,
                'evaluated_at' => Carbon::now()->subDay(),
            ]
        );

        $citraEvaluation = Evaluation::firstOrCreate(
            ['submission_id' => $citraSubmission->id],
            [
                'teacher_id' => $teacher->id,
                'score' => 92,
                'feedback' => 'Excellent! Your todo app has great functionality and clean code.',
                'exp_awarded' => 138,
                'evaluated_at' => Carbon::now()->subDay(),
            ]
        );

        // Create EXP transactions
        StudentExpTransaction::firstOrCreate(
            [
                'student_id' => $ahmad->id,
                'evaluation_id' => $ahmadEvaluation->id,
            ],
            [
                'task_assignment_id' => $ahmadPortfolio->id,
                'amount' => 85,
                'reason' => 'Evaluation score for Portfolio Website',
            ]
        );

        StudentExpTransaction::firstOrCreate(
            [
                'student_id' => $citra->id,
                'evaluation_id' => $citraEvaluation->id,
            ],
            [
                'task_assignment_id' => $citraTodo->id,
                'amount' => 138,
                'reason' => 'Evaluation score for Todo List App',
            ]
        );

        // Create achievements
        $firstTask = Achievement::firstOrCreate(
            ['slug' => 'first-task'],
            [
                'name' => 'First Task',
                'description' => 'Complete your first task assignment.',
                'icon' => 'check-circle',
                'type' => 'tasks_completed',
                'target_value' => 1,
            ]
        );

        $risingTalent = Achievement::firstOrCreate(
            ['slug' => 'rising-talent'],
            [
                'name' => 'Rising Talent',
                'description' => 'Reach level 2 in your learning journey.',
                'icon' => 'trending-up',
                'type' => 'level_reached',
                'target_value' => 2,
            ]
        );

        $webBuilder = Achievement::firstOrCreate(
            ['slug' => 'web-builder'],
            [
                'name' => 'Web Builder',
                'description' => 'Complete 3 tasks in the Web Development category.',
                'icon' => 'globe',
                'type' => 'category_completed',
                'target_value' => 3,
            ]
        );

        // Award achievements to students
        StudentAchievement::firstOrCreate(
            ['student_id' => $ahmad->id, 'achievement_id' => $firstTask->id],
            ['earned_at' => Carbon::now()->subDay()]
        );

        StudentAchievement::firstOrCreate(
            ['student_id' => $citra->id, 'achievement_id' => $firstTask->id],
            ['earned_at' => Carbon::now()->subDay()]
        );

        StudentAchievement::firstOrCreate(
            ['student_id' => $ahmad->id, 'achievement_id' => $risingTalent->id],
            ['earned_at' => Carbon::now()]
        );
    }
}
