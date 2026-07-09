<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
</head>

<body class="flex justify-center items-center min-h-screen">

    <div  class="w-full max-w-xs ">
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4" >
    <h1 class="flex justify-center align-center mb-8 text-[20px] font-bold">Edit Student</h1>

    <form action="/students/{{ $student->id }}" method="POST">

        @csrf
        @method('PUT')

        <label class="block text-gray-700 text-sm font-bold mb-2 ">Name</label>
        <input
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            id="username" type="text" name="name" value="{{ $student->name }}">

        <br><br>
        <label class="block text-gray-700 text-sm font-bold mb-2">Age</label>
        <input
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            id="username" type="number" name="age" value="{{ $student->age }}">

        <br><br>

        <label class="block text-gray-700 text-sm font-bold mb-2">Course</label>
        <input
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            id="username" type="text" name="course" value="{{ $student->course }}">

        <br><br>

        <button type="submit">
            Update Student
        </button>

    </form>
    </div>
    </div>

    <script src="https://cdn.tailwindcss.com"></script>
</body>

</html>