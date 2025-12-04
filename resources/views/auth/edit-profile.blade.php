<x-layout>

    <h1 class="title">Edit Profile</h1>
    <div class="mx-auto max-w-screen-sm card">
        @if (session('success'))
        <x-flashMsg msg="{{session('success')}}"/>            
        @endif

          <form action="{{route('profile.update')}}" method="POST" 
    enctype="multipart/form-data">
    @csrf

    {{-- username --}}
        <div class="mb-4">
            <label for="username">Username</label>
            <input type="text" name="username" value="{{old('username', $authenticatedUser->username)}}" class="input">
        </div>

         {{-- email --}}
        <div class="mb-4">
            <label for="email">Email</label>
            <input type="text" name="email" value="{{old('email', $authenticatedUser->email)}}" class="input">
        </div>
     
          {{-- password --}}
        <div class="mb-4">
            <label for="password">Password</label>
            <input type="password" name="password"  class="input">
        </div>

          {{--Confirm password --}}
        <div class="mb-4">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation"  class="input">
        </div>
     
       {{-- Avatar --}}
        <div class="mb-6">
            <label for="avatar">Profile Image</label>
            <input type="file" name="avatar"  class="input">
            @if ($authenticatedUser->avatar)
                <img src="{{ $authenticatedUser->avatar ? asset('storage/' . $authenticatedUser->avatar) : asset('img/profile.jpg') }}" alt="Profile image"  
                class="w-16 h-16 rounded-full mt-2">
            @endif
        </div>

        <button class="btn">Update Profile</button>

    </form>

    </div>

  




</x-layout>