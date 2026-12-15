<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $companySetting->app_name ?? 'BABER APP' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: '#8B4500', brandDark: '#723800' },
                    fontFamily: { serif: ['Georgia', 'Times New Roman', 'serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-[#ece6d8] font-serif flex justify-center min-h-screen">
    <main class="w-full max-w-[430px] min-h-screen bg-[#FFFBE6] bg-cover bg-center flex flex-col items-center px-9 pt-14 pb-12 shadow-xl"
          style="background-image: url('{{ asset('assets/bg-login.png') }}');">
        <img src="{{ asset('assets/logo.png') }}" alt="BABER APP" class="w-60 max-w-[82%] h-auto mb-16">

        <form method="POST" action="{{ route('login.attempt') }}" class="w-full max-w-[300px]">
            @csrf

            @if($errors->any())
                <div class="bg-red-100 text-red-800 border border-red-300 rounded-xl px-3.5 py-2.5 font-sans text-sm mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-4">
                <label for="username" class="block font-sans text-base text-[#111111] mb-1.5 pl-1.5">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                       class="w-full h-11 px-4 rounded-full border-[1.5px] border-[#222222] bg-[#EFEFEF] focus:bg-white focus:border-brand text-base text-[#111111] outline-none">
            </div>

            <div class="mb-4">
                <label for="password" class="block font-sans text-base text-[#111111] mb-1.5 pl-1.5">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full h-11 px-4 rounded-full border-[1.5px] border-[#222222] bg-[#EFEFEF] focus:bg-white focus:border-brand text-base text-[#111111] outline-none">
            </div>

            <button type="submit"
                    class="w-full mt-4 bg-brand hover:bg-brandDark text-white font-serif text-2xl tracking-wider py-3.5 px-5 rounded-sm shadow-lg transition cursor-pointer">
                LOGIN
            </button>
        </form>

        <div class="mt-5 font-sans text-xs text-[#5c4028] text-center bg-[#FFFBE6]/90 px-3 py-1.5 rounded-lg">
            Demo: <strong>anggia</strong> / <strong>password</strong>
        </div>
    </main>
</body>
</html>
