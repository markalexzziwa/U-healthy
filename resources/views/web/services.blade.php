@extends('layouts.app')

@section('title', 'Our Services - THE MATRIX Pharmacy')

@section('content')
    <div class="bg-white">
        <!-- Hero -->
        <div class="bg-gradient-to-r from-matrix-green to-matrix-blue text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">What We Offer</h1>
                <p class="text-xl max-w-2xl mx-auto">Everything you need to run a modern, efficient pharmacy</p>
            </div>
        </div>

        <!-- Service List -->
        <div class="container mx-auto px-4 py-16">
            <div class="grid md:grid-cols-2 gap-10">
                <!-- Inventory Management -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Inventory Management</h2>
                    <p class="text-gray-600 mb-4">Track medicines by batch, expiry date, and manufacturer. Set low‑stock alerts and get expiry notifications. Supports FIFO to reduce waste.</p>
                    <ul class="text-sm text-gray-500 space-y-1">
                        <li>✓ Batch & serial number tracking</li>
                        <li>✓ Automatic stock adjustments on purchases/sales</li>
                        <li>✓ Barcode scanning ready</li>
                    </ul>
                </div>

                <!-- Point of Sale (POS) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 21v-6"></path></svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Point of Sale (POS)</h2>
                    <p class="text-gray-600 mb-4">Fast, intuitive checkout designed for busy pharmacy counters. Search products instantly, apply discounts, and print receipts.</p>
                    <ul class="text-sm text-gray-500 space-y-1">
                        <li>✓ Lightning‑fast product search</li>
                        <li>✓ Automatic inventory deduction</li>
                        <li>✓ Receipt printing & sharing</li>
                    </ul>
                </div>

                <!-- Supplier & Purchase Management -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Supplier & Purchase Management</h2>
                    <p class="text-gray-600 mb-4">Record purchases from suppliers, link them to invoices, and automatically increase stock levels.</p>
                    <ul class="text-sm text-gray-500 space-y-1">
                        <li>✓ Supplier database with contact info</li>
                        <li>✓ Purchase order tracking</li>
                        <li>✓ Auto‑stock replenishment</li>
                    </ul>
                </div>

                <!-- Reports & Analytics -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Reports & Analytics</h2>
                    <p class="text-gray-600 mb-4">Make data‑driven decisions with sales reports, profit analysis, and inventory insights.</p>
                    <ul class="text-sm text-gray-500 space-y-1">
                        <li>✓ Daily/monthly sales reports</li>
                        <li>✓ Low stock and expiring product alerts</li>
                        <li>✓ Profit & loss dashboard</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="bg-gray-50 py-16">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-2xl font-bold mb-4">Ready to transform your pharmacy?</h2>
                <a href="{{ route('register') }}" class="inline-block bg-matrix-green text-white px-6 py-3 rounded-full font-semibold hover:shadow-lg transition">Start Free Trial</a>
            </div>
        </div>
    </div>
@endsection
