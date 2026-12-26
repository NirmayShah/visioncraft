<footer class="bg-brand-900 text-slate-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
        <div>
            <h3 class="text-white text-lg font-bold mb-3">VisionCraft</h3>
            <p class="text-slate-400">Precision optical eyewear crafted with Italian acetate, featherweight titanium, and prescription-ready lenses.</p>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-3">Shop</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('products.index', ['category' => 'eyeglasses']) }}" class="hover:text-white">Eyeglasses</a></li>
                <li><a href="{{ route('products.index', ['category' => 'sunglasses']) }}" class="hover:text-white">Sunglasses</a></li>
                <li><a href="{{ route('products.index', ['category' => 'blue-light']) }}" class="hover:text-white">Blue-Light Glasses</a></li>
                <li><a href="{{ route('products.index', ['category' => 'kids']) }}" class="hover:text-white">Kids Eyewear</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-3">Support &amp; Account</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('eye-exam') }}" class="hover:text-white">Book an Eye Exam</a></li>
                <li><a href="{{ route('faq') }}" class="hover:text-white">FAQ &amp; Care Guide</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-white">About Us</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white">Contact Us</a></li>
                @guest
                    <li><a href="{{ route('login') }}" class="hover:text-white">Sign In</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white">Create Account</a></li>
                    <li><a href="{{ route('password.request') }}" class="hover:text-white">Forgot Password</a></li>
                @else
                    <li><a href="{{ route('account.index') }}" class="hover:text-white">My Account</a></li>
                    <li><a href="{{ route('account.orders') }}" class="hover:text-white">My Orders</a></li>
                    <li><a href="{{ route('account.prescriptions') }}" class="hover:text-white">Prescriptions</a></li>
                @endguest
            </ul>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-3">Contact</h4>
            <p class="text-slate-400">hello@visioncraft.example</p>
            <p class="text-slate-400 mt-1">Mon–Sat, 10:00 AM – 7:00 PM</p>
        </div>
    </div>
    <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} VisionCraft Eyewear. Built with Laravel &amp; Neon PostgreSQL.
    </div>
</footer>
