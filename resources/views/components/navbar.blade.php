<header class="bg-white border-b border-slate-200 sticky top-0 z-40" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-brand-900">
            Vision<span class="text-brand-500">Craft</span>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Home</a>
            <a href="{{ route('products.index') }}" class="hover:text-brand-600">Products</a>
            <a href="{{ route('eye-exam') }}" class="hover:text-brand-600">Eye Exam</a>
            <a href="{{ route('about') }}" class="hover:text-brand-600">About Us</a>
            <a href="{{ route('faq') }}" class="hover:text-brand-600">FAQ &amp; Care</a>
            <a href="{{ route('contact') }}" class="hover:text-brand-600">Contact</a>
        </nav>

        <div class="flex items-center gap-3 text-sm font-medium">
            <a href="{{ route('cart.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:border-brand-500 hover:text-brand-600">
                Cart
            </a>
            @auth
                <a href="{{ route('account.index') }}" class="px-3 py-1.5 rounded-lg bg-brand-600 text-white hover:bg-brand-700">My Account</a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-600 hover:text-rose-600 hover:border-rose-300">Logout</button>
                </form>
            @else
                <a href="{{ route('register') }}" class="hidden sm:inline text-slate-600 hover:text-brand-600">Register</a>
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-brand-600 text-white hover:bg-brand-700">Sign In</a>
            @endauth
            <button type="button" @click="open = !open" class="md:hidden p-2 rounded-lg border border-slate-300 text-slate-600" aria-label="Toggle menu">
                ☰
            </button>
        </div>
    </div>

    <div x-show="open" class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-sm font-medium text-slate-700">
        <a href="{{ route('home') }}" class="block py-1">Home</a>
        <a href="{{ route('products.index') }}" class="block py-1">Products</a>
        <a href="{{ route('eye-exam') }}" class="block py-1">Eye Exam</a>
        <a href="{{ route('about') }}" class="block py-1">About Us</a>
        <a href="{{ route('faq') }}" class="block py-1">FAQ &amp; Care</a>
        <a href="{{ route('contact') }}" class="block py-1">Contact</a>
        @guest
            <a href="{{ route('register') }}" class="block py-1 text-brand-600">Create Account</a>
            <a href="{{ route('password.request') }}" class="block py-1 text-slate-500">Forgot Password</a>
        @endguest
    </div>
</header>
