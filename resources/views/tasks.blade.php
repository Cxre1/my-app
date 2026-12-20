<!DOCTYPE html>
    <html>
        <head>
            <title>Task Manager</title>
</head>
                <body>
                    <h1>Task Manager</h1>
                    <table border="1" cellpadding="10">
                    <tr>
                        <th>Title</th>
                        <th>description</th>
                        <th>status</th>
</tr>
                        @foreach ($tasks as $task)
<tr>
<td>{{ $task->title }}</td>
<td>{{ $task->description }}</td>
<td>{{ $task->is_completed ? 'Completed' : 'Pending' }}</td>
</tr>
@endforeach
</table>
</body>
</html>