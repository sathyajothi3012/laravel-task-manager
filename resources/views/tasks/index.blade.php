<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .app-card {
            max-width: 650px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            padding: 30px;
        }

        .app-title {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }

        .task-input {
            border-radius: 8px;
        }

        .list-group-item {
            border: none;
            border-radius: 10px;
            margin-bottom: 10px;
            background-color: #f9fafb;
            transition: all 0.2s ease;
        }

        .list-group-item:hover {
            background-color: #eef2f7;
            transform: scale(1.01);
        }

        .task-title {
            font-size: 16px;
            font-weight: 500;
        }

        .completed {
            text-decoration: line-through;
            color: #6c757d;
        }

        .badge {
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .btn-sm {
            border-radius: 6px;
        }
    </style>
</head>

<body class="py-5">

<div class="app-card">

    <h2 class="app-title"> Task Manager</h2>

    <!-- Search -->
    <form method="GET" action="/" class="mb-4">
        <input 
            type="text" 
            name="search" 
            class="form-control task-input"
            placeholder="Search tasks..."
            value="{{ request('search') }}"
        >
    </form>

    <!-- Add Task -->
    <form method="POST" action="/tasks" class="mb-3">
        @csrf

        <input 
            type="text" 
            name="title" 
            class="form-control task-input mb-2" 
            placeholder="Add a new task"
        >

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button class="btn btn-primary w-100">Add Task</button>
    </form>

    <!-- Task List -->
    <ul class="list-group mt-4">
        @forelse($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">

                <div>
                    <div class="task-title {{ $task->is_completed ? 'completed' : '' }}">
                        {{ $task->title }}
                    </div>

                    <span class="badge {{ $task->is_completed ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ $task->is_completed ? 'Completed' : 'Pending' }}
                    </span>
                </div>

                <form method="POST" action="/tasks/{{ $task->id }}/toggle">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-outline-secondary btn-sm">
                        Toggle
                    </button>
                </form>

            </li>
        @empty
            <li class="list-group-item text-center text-muted">
                No tasks found
            </li>
        @endforelse
    </ul>

</div>

</body>
</html>
