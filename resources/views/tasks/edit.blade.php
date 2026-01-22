<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .app-card {
            max-width: 500px;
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

        .form-control {
            border-radius: 8px;
        }

        .form-check-input {
            cursor: pointer;
        }

        .btn {
            border-radius: 8px;
        }

        .btn-outline-secondary {
            text-decoration: none;
        }
    </style>
</head>

<body class="py-5">

<div class="app-card">

    <h2 class="app-title">✏️ Edit Task</h2>

    <form method="POST" action="/tasks/{{ $task->id }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Task Title</label>
            <input 
                type="text" 
                name="title" 
                class="form-control"
                value="{{ $task->title }}"
                required
            >
        </div>

        <div class="form-check mb-4">
            <input 
                type="checkbox" 
                name="is_completed" 
                class="form-check-input"
                id="completed"
                {{ $task->is_completed ? 'checked' : '' }}
            >
            <label class="form-check-label" for="completed">
                Mark as completed
            </label>
        </div>

        <div class="d-flex justify-content-between">
            <a href="/" class="btn btn-outline-secondary">
                ← Back
            </a>

            <button class="btn btn-success">
                Update Task
            </button>
        </div>
    </form>

</div>

</body>
</html>
