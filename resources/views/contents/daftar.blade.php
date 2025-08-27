<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Daftar Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-600 to-indigo-800 flex items-center justify-center p-5">
    <div class="bg-white bg-opacity-95 backdrop-blur-sm rounded-3xl p-10 w-full max-w-md shadow-2xl border border-white border-opacity-20">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Register</h1>
            <p class="text-sm text-gray-600">Daftarkan akun untuk melanjutkan</p>
        </div>

        <form action="{{ route('register.store') }}" method="post" id="registerForm">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="w-full px-4 py-3 text-sm border-2 border-gray-300 rounded-xl bg-white transition-all duration-300 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 placeholder-gray-400"
                    placeholder="Masukkan nama Anda"
                    required>
                @error('name')
                <p class="text-red-500 text-xs">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="w-full px-4 py-3 text-sm border-2 border-gray-300 rounded-xl bg-white transition-all duration-300 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 placeholder-gray-400"
                    placeholder="Masukkan email Anda"
                    required>
                @error('email')
                <p class="text-red-500 text-xs">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                <div class="relative">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-4 py-3 pr-12 text-sm border-2 border-gray-300 rounded-xl bg-white transition-all duration-300 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 placeholder-gray-400"
                        placeholder="Masukkan kata sandi"
                        required>
                    <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 text-sm p-1" onclick="togglePassword()">
                        👁️
                    </button>
                </div>
                @error('password')
                <p class="text-red-500 text-xs">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <input
                        type="password"
                        id="password"
                        name="password_confirmation"
                        class="w-full px-4 py-3 pr-12 text-sm border-2 border-gray-300 rounded-xl bg-white transition-all duration-300 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 placeholder-gray-400"
                        placeholder="Masukkan konfirmasi kata sandi"
                        required>
                    <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 text-sm p-1" onclick="togglePassword()">
                        👁️
                    </button>
                </div>
                @error('password_confirmation')
                <p class="text-red-500 text-xs">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg mb-5">
                Daftar
            </button>

        </form>

        <div class="text-center text-sm text-gray-600">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-500 font-semibold hover:underline">Masuk di sini</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.absolute button');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = '👁️';
            }
        }
    </script>
</body>

</html>