<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course</title>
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

        form {
            background: white;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            max-width: 600px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        a {
            margin-left: 10px;
            text-decoration: none;
            color: #555;
        }

        a:hover {
            color: #000;
        }
    </style>
</head>
<body>

<h1>Add New Course</h1>

<form method="POST" action="{{ route('courses.store') }}">
    @csrf

    <label for="name">Course Name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" required>

    <label for="code">Course Code</label>
    <input type="text" id="code" name="code" value="{{ old('code') }}" required>

    <label for="nbOfCredits">Number of Credits</label>
    <input type="number" id="nbOfCredits" name="nbOfCredits" value="{{ old('nbOfCredits') }}" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>

    <button type="submit">Save Course</button>
    <a href="{{ url('/courses') }}">Cancel</a>
</form>

</body>
</html>
