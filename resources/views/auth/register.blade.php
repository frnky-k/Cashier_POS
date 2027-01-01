<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <section class='p-3'>
            <h1 class="text-4xl mb-4">Register</h1>
            <form action="/register", method='POST'>
                @csrf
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
                <a href="/login">already have an account?</a>
            </form>
            
            </section>
</body>
</html>