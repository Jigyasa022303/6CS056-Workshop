
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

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

    <form action="/courses/{{ $course->id }}" method="POST">

        @csrf
        @method('PUT')

        <label>Course Name:</label><br>
        <input type="text" name="name"
               value="{{ old('name', $course->name) }}">
        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration"
               value="{{ old('duration', $course->duration) }}">
        <br><br>

        <label>Fee:</label><br>
        <input type="number" step="0.01" name="fee"
               value="{{ old('fee', $course->fee) }}">
        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty">

            <option value="Easy"
                {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>
                Easy
            </option>

            <option value="Medium"
                {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>
                Medium
            </option>

            <option value="Hard"
                {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>
                Hard
            </option>

        </select>
        <br><br>

        <label>Active Status:</label><br>

        <input type="hidden" name="is_active" value="0">

        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
        Active

        <br><br>

        <button type="submit">Update Course</button>

    </form>

</body>
</html>
