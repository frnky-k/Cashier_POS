<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LokaCoffee</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <h1 class='text-5xl font-bold'>Welcome to Loka Coffee</h1>
        <hr>
        <h1>Congratulation, You already Login</h1>
        <form action="/logout" method='POST'>
            @csrf
            <button class='border rounded-md text-white bg-blue-600 p-3'>Logout</button>
        </form>
    </div>
</body>
</html>