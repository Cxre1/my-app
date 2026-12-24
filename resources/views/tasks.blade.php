<!DOCTYPE html>
    <html>
        <head>
            <title>Task Manager</title>
</head>
                <body>
                    <p>Welcome, {{ auth()->user()->name }}</p>

<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>


                    <h1>Task Manager</h1>
                <form action="/tasks" method="GET">

    <input type="text" name="search"

        placeholder="Search tasks"

        value="{{ request('search') }}">
        <select name="status">
    <option value="">All Tasks</option>
    <option value="1" @selected(request('status') === '1')>Completed</option>
    <option value="0" @selected(request('status') === '0')>Pending</option>
</select>

<button type="submit">Search</button>
<a href="/tasks">Reset</a>
</form>

<br>

<form action="/tasks" method="POST">
    @csrf

    <input type="text" name="title" placeholder="Title" required>

    <input type="text" name="description" placeholder="Description" required>

    <button type="submit">Add Task</button>
</form>

<br>
                    <table border="1" cellpadding="10">
                    <tr>
                        <th>Title</th>
                        <th>description</th>
                        <th>status</th>
                        <th>Actions</th>
</tr>
                        @foreach ($tasks as $task)
<tr>
<td>{{ $task->title }}</td>
<td>{{ $task->description }}</td>
<td>{{ $task->is_completed ? 'Completed' : 'Pending' }}</td>
<td>
    <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $task->title }}" required>

        <input type="text" name="description" value="{{ $task->description }}" required>

        <button type="submit">Update</button>
    </form>
    <form action="/tasks/{{ $task->id }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
<form action="/tasks/{{ $task->id }}/toggle" method="POST">
    @csrf
    @method('PATCH')
    <button type="submit">Change Status</button>
</form>
</td>
</tr>
@endforeach
</table>
<div style="margin-top: 20px;">
        @if ($tasks->previousPageUrl())
              <a href="?{{ http_build_query(request()->except('page') + ['page' => $tasks->currentPage() - 1]) }}">Previous</a>
                @endif

    Page {{ $tasks->currentPage() }} of {{ $tasks->lastPage() }}

    @if ($tasks->hasMorePages())

      <a href="?{{ http_build_query(request()->except('page') + ['page' => $tasks->currentPage() + 1]) }}">Next</a>

    @endif

</div>
</body>
</html>