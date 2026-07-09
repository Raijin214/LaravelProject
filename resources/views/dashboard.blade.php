<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body class="flex min-h-screen">

    <aside class="w-[250px] bg-gray-800 text-white">
        <h2 class="flex justify-center pt-2">Welcome, {{ Auth::user()->name }}!</h2>
        <div class="p-6 text-2xl font-bold border-b border-gray-700"> Dashboard</div>
        <nav class="mt-4">
            <a href="#" class="block px-6 py-3 hover:bg-gray-700">Home</a>
            <a href="#" class="block px-6 py-3 hover:bg-gray-700">Users</a>
            <a href="#" class="block px-6 py-3 hover:bg-gray-700">Settings</a>
            <a href="#" class="block px-6 py-3 hover:bg-red-700">Logout</a>
        </nav>

        <iframe class=" w-[230px] h-[250px] border rounded ml-2 mr-2 mt-20" loading="lazy" allowfullscreen
            src="https://www.google.com/maps/embed/v1/place?key={{ env('GOOGLE_MAP_API_KEY') }}&q=Sandigangbayan,Philippines">
        </iframe>
    </aside>


    <main class="flex-1 bg-gray-100 p-8">
        <h1 class="text-3xl font-bold">Dashboard</h1>
        <div class="mt-20 bg-white rounded-lg shadow ml-3 mr-3">
        </div>
    </main>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function initMap() {

            const manila = {
                lat: 14.5995,
                lng: 120.9842
            };

            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 13,
                center: manila,
            });

            new google.maps.Marker({
                position: manila,
                map: map
            });

        }
    </script>
</body>

</html>