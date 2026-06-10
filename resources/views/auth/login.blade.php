<x-storeLayout>

    <head>
        @vite('resources/css/app.css')
    </head>
    <div class="mx-auto my-4 max-w-sm items-center card ">
        <h1 class='title text-center'>Welcome Back!!</h1>
        <div class = "mx-auto max-w-max">
            <form action="{{ route('login') }}" method ="post">
                @csrf
                

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email">Email</label>
                    <input type="text" name="email" value="{{ old('email') }}"
                        class="input @error('email') ring-red-500 @enderror">

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Password --}}
                <div class="mb-4">
                    <label for="password">Password</label>
                    <input type="password" name="password"
                        class="input
        @error('password') ring-red-500 @enderror">

                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                {{-- remember me checkbox --}}
                <div class="mb-4 flex my-auto">
                    <input type="checkbox" name="remember" id="remember" >
                    <label for="remember" class="mx-1">Remember Me</label>
                </div>
                @error('failed')
                <p class="error text-bold">{{ $message }}</p>
                @enderror
                
                {{-- Submit Button --}}
                <button type = 'submit' class="btn my-1">Login </button>

            </form>

        </div>

    </div>

</x-storeLayout>
