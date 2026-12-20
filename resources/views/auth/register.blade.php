<x-layouts.app title="Register" :narrow="true">
    <div class="
    w-full max-w-md mx-auto
    flex justify-evenly shadow-lg
    bg-[#F3F6F4] rounded-lg border ">
        <div class="card-body">
            <div class="text-center">

                <h1 class="font-bold
                text-5xl py-4 
                
                text-[#463A5D]">
                    Create your account
                    </h1>
                <p class="">Join the Training Institute portal to manage courses & students</p>
            </div>
            <div class="px-8 py-7" >

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                <x-form-input name="name" label="Full Name" placeholder="Sita Shrestha" required />
                <x-form-input name="email" label="Email Address" type="email" placeholder="name@institute.edu.np" required />
                <x-form-input name="password" label="Password" type="password" placeholder="Minimum 8 characters" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" placeholder="Re-enter password" required />

                <button type="submit" 
                class="
                text-center
                 mt-4
                bg-[#9CB687]
                py-1 px-2
                rounded-md
                hover:bg-[#7B9268]">
                Create Account
                </button>
            </form>

            <div 
            class="mt-4 flex flex-col items-center gap-2 text-center">
                Already have an account? <a href="{{ route('login') }}"
                class="bg-[#9CB687]
                py-1 px-2
                rounded-md
                hover:bg-[#7B9268]"
                >Sign in</a>
            </div>
            </div>
        </div>
    </div>
</x-layouts.app>