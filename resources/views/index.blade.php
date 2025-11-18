<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/app.js')
</head>
<body>
    <ul id="task-list">
        @foreach ($tasks as $task)
            <li id="{{ $task->id }}">
                <p>{{ $task->task }}</p>
                <button onclick="deleteTask('{{ $task->id }}')">delete</button>
            </li>
        @endforeach
    </ul>

    <input id="task-input" type="text">
    <button onclick="addTask()">add task</button>

    @vite('resources/js/test.js')
</body>
</html>