<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — LapAs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-[#F2F5F9] text-[#111827]">
    <div class="w-full max-w-md bg-white p-8 border border-[#CBD5E1] shadow-sm">
        <div class="text-center mb-8">
            <h1 class="font-serif text-3xl font-medium text-[#162B4D] mb-2">LapAs Admin</h1>
            <p class="text-sm text-[#475569]">Silakan masuk untuk mengelola konten website.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm p-3 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3 py-2 border border-[#CBD5E1] focus:outline-none focus:border-[#162B4D]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full px-3 py-2 border border-[#CBD5E1] focus:outline-none focus:border-[#162B4D]">
            </div>
            <button type="submit" class="w-full py-3 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38] transition-colors mt-2">
                Masuk Dashboard
            </button>
        </form>
    </div>
</body>
</html>