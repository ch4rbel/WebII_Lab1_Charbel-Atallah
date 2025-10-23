<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #333;
            padding: 40px;
        }

        h1 {
            color: #2c3e50;
        }

        a {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        a:hover {
            background-color: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        form {
            display: inline;
        }

        button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #c0392b;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Courses</h1>
<a href="{{ route('courses.create') }}">Add New Course</a>

<table>
    <thead>
    <tr>
        <th>Name</th>
        <th>Code</th>
        <th>Credits</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    @forelse($courses as $course)
        <tr>
            <td>{{ $course->name }}</td>
            <td>{{ $course->code }}</td>
            <td>{{ $course->nbOfCredits }}</td>
            <td>{{ $course->description }}</td>
            <td>
                <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                <form method="POST" action="{{ route('courses.destroy', $course->id) }}" onsubmit="return confirm('Delete this course?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="text-align:center; color:#888;">No courses found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="pagination">
    {{ $courses->links() }}
</div>

</body>
</html>
