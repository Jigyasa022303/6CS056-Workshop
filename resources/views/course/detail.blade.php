
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>

    <h1>Course Details</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <p><strong>Course ID:</strong> {{ $course->id }}</p>

    <p><strong>Course Name:</strong> {{ $course->name }}</p>

    <p><strong>Description:</strong> {{ $course->description }}</p>

    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>

    <p><strong>Fee:</strong> {{ $course->fee }}</p>

    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>

    <p>
        <strong>Status:</strong>
        {{ $course->is_active ? 'Active' : 'Inactive' }}
    </p>

    <br>

    <a href="/courses">Back to Course List</a>

    |

    <a href="/courses/{{ $course->id }}/edit">Edit Course</a>

</body>
</html>
