<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <form method="POST" action="{{ route('login.post') }}" class="bg-white p-8 rounded-lg shadow-md w-96">
        <h1 class="text-2xl font-bold mb-6 text-center">Login Admin</h1>
        <p class="text-red-500 text-sm mb-2"></p>
        <input type="email" name="email" placeholder="Email"
               class="w-full border p-2 rounded mb-3" required>
        <input type="password" name="password" placeholder="Password"
               class="w-full border p-2 rounded mb-3" required>
        <button class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Login</button>
        <p class="text-xs text-gray-500 mt-3 text-center">admin@rs.com / password</p>
    </form>
</body>
</html>