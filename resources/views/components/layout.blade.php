<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
      <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-slate-100 text-slate-900">
    <header class="bg-slate-800 shadow-lg">
        <nav>
            <a href="{{ route('posts.index') }}" class="nav-link">Home</a>

            @auth
                <div class="relative grid place-items-center"
                x-data="{open:false}">
                    {{-- Dropdown menu button --}}
                    <button @click="open= !open"
                    type="button" class="round-btn">
                        {{-- <img src="{{asset('img/img_avatar2.png')}}" alt="profile"> --}}
                        <img src="{{auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) :
asset('img/profile.jpg')}}" class="w-8 h-8 rounded-full object-cover"
alt="profile">
                    </button>


                    {{-- dropdown menu --}}
                        <div x-show="open" @click.outside="open=false"
                        class="bg-[#1c283c] shadow-lg absolute top-10 right-0 rounded-lg overflow-hidden font-light min-w-[180px]">
                            <p class="px-4 py-2 text-sm text-white border-b border-gray-700 text-center font-semibold">{{auth()->user()->username}}</p>

                            @if (auth()->user()->role==='admin')
                                <a href="{{route('admin.dashboard')}}" class="block hover:bg-black px-4 py-2 text-white">Admin Panel</a>
                            @endif

                            <a href="{{route('dashboard')}}" class="block hover:bg-black px-4 py-2 text-white">Dashboard</a>
                            <a href="{{route('profile.edit')}}" class="block hover:bg-black px-4 py-2 text-white">Edit Profile</a>

                            <form action="{{route('logout')}}" method="Post">
                                @csrf
                                                                <button class="block w-full text-left text-white
                                hover:bg-black pl-4 pr-8 py-2">Logout</button>
                            </form>

                        </div>
                </div>
            @endauth

            @guest
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="nav-link">Register</a>
                </div>
            @endguest


        </nav>
    </header>

    <main class="py-8 px-4 mx-auto max-w-screen-lg">
        {{ $slot }}
    </main>
</body>

</html>
