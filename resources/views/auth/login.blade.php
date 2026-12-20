<x-layouts.app title="Login" :narrow="true">
    <div class="shadow-lg bg-[#F3F6F4]  w-full max-w-md border rounded-xl p-6 sm:p-8>
        <div class="justify-evenly">
            <div class="text-center">
                <h1 class=" font-bold
                text-6xl py-4
                w-full max-w-md mx-auto
                text-[#463A5D]">
                    Welcome Back
                    </h1>
                <h2>Sign in to access your courses and student records</h2>
            </div>
            <form method="post" action="{{ route('login') }}"
            class="px-7">
                @csrf
                <x-form-input name="email" label="Email Address" type="email" placeholder="email@institute.edu.np" required />
                <x-form-input name="password" label="Password" type="password" placeholder="Enter your Password" required />

                <button type="submit" class="bg-[#9CB687]
                py-1 px-2
                rounded-md
                hover:bg-[#7B9268]">Sign In</button>
            </form>

            <div class="mt-4 flex flex-col items-center gap-2 text-center py-5
            ">
                Don't have an account? 
                <a href="{{ route('register') }}"
                class="
                inline-block w-fit
                bg-[#9CB687]
                py-2 px-2
                rounded-md
                hover:bg-[#7B9268]" >
                    Create an account
                </a>
            </div>
        </div>
    </div>

</x-layouts.app>