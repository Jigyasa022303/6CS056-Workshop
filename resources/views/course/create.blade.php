
<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
</head>
<body>

    <h1>Create New Course</h1>

    <a href="/courses">Back to Course List</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/courses" method="POST">
        @csrf

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration" value="{{ old('duration') }}">
        <br><br>

        <label>Fee:</label><br>
        <input type="number" step="0.01" name="fee" value="{{ old('fee') }}">
        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty">
            <option value="">Select Difficulty</option>
            <option value="Easy">Easy</option>
            <option value="Medium">Medium</option>
            <option value="Hard">Hard</option>
        </select>
        <br><br>

        <label>Active Status:</label><br>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" checked>
        Active
        <br><br>

        <button type="submit">Save Course</button>

    </form>

</body>
</html>
