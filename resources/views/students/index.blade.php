<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Student List</h2>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <input name="name" placeholder="Name" required>
        <input name="class" placeholder="Class" required>
        <button>Add Student</button>
    </form>

    <hr>

    <ul>
        @foreach ($Students as $student)
            <li>
                <a href="{{ route('students.show',$student) }}">
                    {{ $student->name }} ({{ $student->class }})
                </a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button>Delete</button>
                </form>
        @endforeach
</body>
</html>
