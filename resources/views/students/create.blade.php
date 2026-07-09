<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body class="flex justify-center items-center min-h-screen">


    <div class="bg-white shadow-md border-2 border-black-100 rounded pl-20 pr-20 px-8 pt-10 pb-8 mb-4">
        <h1 class="flex justify-center align-center mb-8 text-[20px] font-bold">REGISTRATION FORM</h1>
        <form action="/students" method="POST">

            @csrf

            <label class="block text-gray-700 text-sm font-bold mb-2 ">Name</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    id="username" type="text" name="name" required>

            <br><br>
            <label class="block text-gray-700 text-sm font-bold mb-2">Age</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    id="username" type="number" name="age" required>

            <br><br>

            <label class="block text-gray-700 text-sm font-bold mb-2">Course</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    id="username" type="text" name="course" required>

            <br><br>
            <div class="flex justify-center align-center">
            <button class="bg-blue-500 py-2 px-4 rounded" type="submit">
                Register
            </button>
            <a class="bg-red-500 py-2 px-4 rounded ml-2" href="/">
                Back
            </a>
            </div>

        </form>
    </div>
    <script src="http://cdn.tailwindcss.com"></script>
</body>

</html>