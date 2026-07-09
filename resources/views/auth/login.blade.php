<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body class="flex justify-evenly align-center items-center min-h-screen">

    <div class="bg-white-200 border-2 py-20 px-5 pl-20 pr-20 rounded shadow-md">
        <h1 class="flex justify-center mb-[30px] text-[30px] font-bold">Login</h1>



        <form action="/login" method="POST">
            @csrf

            <label>Email</label><br>
            <input
                class="shadow appearance-none border rounded py-2 px-3 w-full leading-tight focus:ouline-none focus:shadow-ouline"
                type="email" name="email" placeholder="Email">

            <br><br>

            <label>Password</label><br>
            <input
                class="shadow appearance-none border rounded py-2 px-3 w-full leading-tight focus:ouline-none focus:shadow-outline"
                type="password" name="password" placeholder="Password">

            <br><br>

            <div class="flex justify-evenly align-center">
                <button
                    class="flex justify-center item-center bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-700 transition-all duration-300"
                    type="submit">
                    Login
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
    <script src="https://cdn.tailwindcss.com"></script>
</body>

</html>