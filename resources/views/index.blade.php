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
        @auth
            <h1>Congratulation, You already Login</h1>
            <form action="/logout" method='POST'>
                <button class='border rounded-md text-white bg-blue-600 p-3'>Logout</button>
            </form>
        @else
            <section class='p-3'>
            <h1 class="text-4xl mb-4">Register</h1>
            <form action="/register", method='POST'>
                <div class='p-4'>
                    <label for="">Username</label>
                    <input type="text" name='name' class='border rounded-sm'>
                </div>
                <div class='p-4'>
                    <label for="">Email</label>
                    <input type="email" name='email' class='border rounded-sm'>
                </div>
                <div class='p-4'>
                    <label for="">Password</label>
                    <input type="password" name='password' class='border rounded-sm'>
                </div>

                <button class='border rounded-md text-white bg-blue-600 p-3'>Register</button>
            </section>
            </form>
            <section class='p-3'>
            <h1 class="text-4xl mb-4">Login</h1>
            <form action="/login", method='POST'>
                <div class='p-4'>
                    <label for="">Username</label>
                    <input type="text" name='name' class='border rounded-sm'>
                </div>
                <div class='p-4'>
                    <label for="">Password</label>
                    <input type="password" name='password' class='border rounded-sm'>
                </div>

                <button class='border rounded-md text-white bg-blue-600 p-3'>Login</button>
            </section>
            </form>
        @endauth
    </div>
</body>
</html>