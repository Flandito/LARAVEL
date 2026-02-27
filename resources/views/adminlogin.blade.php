<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans scroll-smooth min-h-screen flex items-center justify-center">

<div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
    <div class="box-border p-6 bg-white shadow rounded">
        <form name="login" onsubmit="return adminvalidasilogin(event)" class="space-y-5">
            <h2 class="text-xl mb-4">Admin Login</h2>

            <label>Username:</label><br>
            <input type="text" id="adminusername" placeholder="Username" required class="border p-2 mb-3 w-full"><br>

            <label>Password:</label><br>
            <input type="password" id="adminpassword" placeholder="Password" required class="border p-2 mb-3 w-full"><br>

            <button id="adminloginbutton" type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded">
                Login
            </button>
            <button id="button" onclick="window.location.href='{{ route('login') }}'" class="w-full bg-blue-500 text-white px-4 py-2 rounded">
                Kembali ke login biasa
            </button>
             <button id="button" onclick="window.location.href='{{ route('index') }}'" class="w-full bg-blue-500 text-white px-4 py-2 rounded">
                Kembali ke beranda
            </button>
        </form>
    </div>
</div>
<script>
    function adminvalidasilogin() {
    const adminuser = document.getElementById("adminusername").value.trim();
    const adminpass = document.getElementById("adminpassword").value.trim();

    const users = [
        { adminuser: "admin", adminpass: "admin1234" }
    ];

    const foundUser = users.find(
        user => user.adminuser === adminuser && user.adminpass === adminpass
    );

    if (foundUser) {
        const authData = {
            islogin: true,
            user: { adminuser: foundUser.adminuser },
            loginTime: new Date().toISOString()
        };

        localStorage.setItem("auth", JSON.stringify(authData));
        window.location.href = "{{ route('data') }}";
        return false;
    } else {
        alert("Username atau Password salah");
        return false;
    }
}

</script>
</body>
</html>