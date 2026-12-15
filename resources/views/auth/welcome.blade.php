<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - {{ $companySetting->app_name ?? 'BABER APP' }}</title>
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
    <main class="w-full max-w-[430px] min-h-screen bg-[#FFFBE6] bg-cover bg-center flex flex-col justify-between items-center px-8 pt-16 pb-20 shadow-xl"
          style="background-image: url('{{ asset('assets/bg-login.png') }}');">
        <img src="{{ asset('assets/logo.png') }}" alt="BABER APP" class="w-64 max-w-[85%] h-auto mt-3">
        <a href="{{ route('login') }}"
           class="w-[82%] max-w-[290px] bg-brand hover:bg-brandDark active:scale-[0.98] text-white text-center text-2xl tracking-wider py-4 px-6 rounded-sm shadow-lg transition">
            LOGIN
        </a>
    </main>
</body>
</html>
