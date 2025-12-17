<footer class="bg-gray-900 text-white mt-12 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-lg font-bold mb-4">💻 <span class="bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">TechLap</span></h3>
                <p class="text-gray-400">Your trusted partner for finding the perfect laptop.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-4 text-cyan-400">Quick Links</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('products.index') }}" class="hover:text-cyan-400 transition-colors duration-200">Laptops</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-cyan-400 transition-colors duration-200">Home</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4 text-cyan-400">Account</h4>
                <ul class="space-y-2 text-gray-400">
                    @auth
                        <li><a href="{{ route('orders.index') }}" class="hover:text-cyan-400 transition-colors duration-200">My Orders</a></li>
                        <li><a href="{{ route('wishlist.index') }}" class="hover:text-cyan-400 transition-colors duration-200">Wishlist</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-cyan-400 transition-colors duration-200">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-cyan-400 transition-colors duration-200">Register</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4 text-cyan-400">Contact</h4>
                <p class="text-gray-400">Email: info@techlap.com</p>
                <p class="text-gray-400">Phone: +1 234 567 8900</p>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; {{ date('Y') }} TechLap. All rights reserved.</p>
        </div>
    </div>
</footer>

