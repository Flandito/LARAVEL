<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans scroll-smooth min-h-screen flex items-center justify-center">

<div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
    <div class="box-border p-6 bg-white shadow rounded">
        <form name="login" onsubmit="return validasilogin(event)" class="space-y-5">
            <h2 class="text-xl mb-4">Login</h2>

            <label>Username:</label><br>
            <input type="text" id="username" placeholder="Username" required class="border p-2 mb-3 w-full"><br>

            <label>Password:</label><br>
            <input type="password" id="password" placeholder="Password" required class="border p-2 mb-3 w-full"><br>

            <button id="button" type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded">
                Login
            </button>
            <button id="button" onclick="window.location.href='{{ route('index') }}'" class="w-full bg-blue-500 text-white px-4 py-2 rounded">
                Kembali ke beranda
            </button>
             <button id="button" onclick="window.location.href='{{ route('adminlogin') }}'" class="w-full bg-blue-500 text-white px-4 py-2 rounded">
                Login Sebagai Admin
            </button>
        </form>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>

<script>
    
</script>
</body>
</html>