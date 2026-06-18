<footer class="bg-gray-900 text-gray-300 mt-20">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand column -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-matrix-green to-matrix-blue rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">M</span>
                    </div>
                    <span class="text-xl font-bold text-white">THE MATRIX</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">Smart pharmacy management for modern African pharmacies. Serving patients faster with reliable technology.</p>
            </div>

            <!-- Quick Links (safe, uses existing routes) -->
            <div>
                <h4 class="text-white font-semibold text-lg mb-4 border-b border-gray-700 pb-2">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-matrix-green transition">Dashboard</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-matrix-green transition">Inventory</a></li>
                    <li><a href="{{ route('sales.pos') }}" class="hover:text-matrix-green transition">POS</a></li>
                    <li><a href="{{ route('reports.sales') }}" class="hover:text-matrix-green transition">Reports</a></li>
                </ul>
            </div>

            <!-- Support (placeholder links, no errors) -->
            <div>
                <h4 class="text-white font-semibold text-lg mb-4 border-b border-gray-700 pb-2">Support</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-matrix-green transition">Help Center</a></li>
                    <li><a href="#" class="hover:text-matrix-green transition">Contact Support</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-white font-semibold text-lg mb-4 border-b border-gray-700 pb-2">Contact</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        support@matrixpharmacy.com
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        +256 712 345 678
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Kampala, Uganda
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} THE MATRIX Pharmacy. All rights reserved.
        </div>
    </div>
</footer>
