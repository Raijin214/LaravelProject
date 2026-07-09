<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <h1 class="flex pl-[50px] text-[20px] font-[700] w-bold justify-center">Students</h1>
    <div class="flex pl-2 justify-center align-center">

        <a href="/register">
            <button class="bg-green-500 py-2 px-4 rounded text-white hover:bg-green-800">Add Student</button>
        </a>

        <a href="/">
            <button class="bg-blue-500 py-2 px-4 rounded text-white hover:bg-red-400 ml-5">Back</button>
        </a>
    </div>


    <!DOCTYPE html>
    <html>

    <head>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-gray-100">

        <div class="max-w-4xl mx-auto mt-10">

            <div class="rounded-lg shadow-lg overflow-hidden">

                <table class="w-full">

                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Age</th>
                            <th class="p-3 text-left">Course</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($students as $student)
                            <tr class="border-b hover:bg-gray-100">
                                <td class="p-3">{{ $student->name }}</td>
                                <td class="p-3">{{ $student->age }}</td>
                                <td class="p-3">{{ $student->course }}</td>
                                <td class="p-3">

                                    <a class=" bg-blue-500 py-2 px-4 rounded text-white mr-5" href="/students/{{ $student->id }}/edit">
                                        Edit
                                    </a>

                                    <form action="/students/{{ $student->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you wanted to delete this?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-500 py-2 px-4 rounded text-white" type="submit">
                                            Delete
                                        </button>

                                    </form>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </body>

    </html>

</body>

</html>