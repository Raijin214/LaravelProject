<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
</head>

<body class="flex justify-center items-center min-h-screen">

    <div class="bg-white shadow-md border-2 border-black-100 rounded pl-20 pr-20 px-8 pt-10 pb-8 mb-4">
        <h1 class="flex justify-center align-center mb-8 text-[20px] font-bold">REGISTRATION FORM</h1>

        <form action="/register" method="POST">
            @csrf

            <label class="text-gray-700 text-sm font-bold mb-2">Name</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                id="username" type="text" name="name" required>

            <br><br>
            <label class="text-gray-700 text-sm font-bold mb-2">Email</label><br>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                type="email" name="email">


            <br><br>
            <label class="text-gray-700 text-sm font-bold mb-2">Password</label><br>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                type="password" name="password">

            <br><br>
            <div class="flex justify-evenly align-center ">
            <button class="flex justify-center item-center bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-700 transition-all duration-300" type="submit">
                Register
            </button>

            <a class="bg-red-300 py-2 px-4 rounded text-white hover:bg-red-700 transition-all duration-300" href="/"> Back</a>
                            
            </div>
            <a class="flex py-2 px-3 rounded border mt-5 hover:bg-blue-400 hover:text-white transition-all duration-300" href="{{ route('google.login') }}"
                class="btn btn-outline-dark w-100">

                <img class=" mr-2" src="https://developers.google.com/identity/images/g-logo.png" width="18">
                Login with Google
            </a>
            </div>

            

        </form>
    </div>
    </div>
    <script src="https://cdn.tailwindcss.com"></script>
</body>

</html>