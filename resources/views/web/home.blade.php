@extends('layouts.app')

@section('title', 'THE MATRIX — Pharmacy Management System')

@section('content')
    <!-- Hero Section with Full‑Width Background Image -->
    <section class="relative bg-cover bg-center bg-no-repeat text-white" style="background-image: url('{{ asset('images/hero-bg.jpg') }}'); background-size: cover;">
        <div class="absolute inset-0 bg-gradient-to-r from-matrix-green/80 to-matrix-blue/80"></div>
        <div class="relative container mx-auto px-4 py-20 md:py-28 z-10">
            <div class="max-w-2xl text-center md:text-left">
                <div class="inline-block bg-white/20 backdrop-blur-sm rounded-full px-4 py-1.5 text-sm font-medium mb-6">
                    Built for African pharmacies
                </div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                    THE MATRIX Pharmacy<br>
                    <span class="text-white/90">Management System</span>
                </h1>
                <p class="text-xl md:text-2xl text-white/90 mb-8 max-w-2xl">
                    Smart, Efficient, and Reliable Pharmacy Operations — from inventory and POS to analytics, all in one beautifully designed platform.
                </p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 mb-8">
                    <span class="bg-white/20 rounded-full px-4 py-2 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        FIFO batch tracking
                    </span>
                    <span class="bg-white/20 rounded-full px-4 py-2 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"></path></svg>
                        Expiry alerts
                    </span>
                    <span class="bg-white/20 rounded-full px-4 py-2 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Role-based access
                    </span>
                </div>
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    @guest
                        <a href="{{ route('register') }}" class="bg-white text-matrix-green px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                            Start Free Trial
                        </a>
                        <a href="{{ route('contact') }}" class="border border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white/10 transition transform hover:-translate-y-0.5">
                            Contact Sales
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="bg-white text-matrix-green px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>
        <div class="relative h-2 bg-gradient-to-r from-transparent via-white/30 to-transparent"></div>
    </section>

    <!-- Statistics Section (buttons improved) -->
    <div class="bg-white py-12 border-y border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="transition-all duration-200 transform hover:-translate-y-1">
                    <div class="text-4xl md:text-5xl font-bold text-matrix-green" id="productsCount">{{ $productsCount }}+</div>
                    <div class="text-gray-600 mt-1">Products tracked</div>
                </div>
                <div class="transition-all duration-200 transform hover:-translate-y-1">
                    <div class="text-4xl md:text-5xl font-bold text-matrix-blue">99.9%</div>
                    <div class="text-gray-600 mt-1">Uptime</div>
                </div>
                <div class="transition-all duration-200 transform hover:-translate-y-1">
                    <div class="text-4xl md:text-5xl font-bold text-matrix-green">&lt;1s</div>
                    <div class="text-gray-600 mt-1">POS checkout</div>
                </div>
                <div class="transition-all duration-200 transform hover:-translate-y-1">
                    <div class="text-4xl md:text-5xl font-bold text-matrix-blue">24/7</div>
                    <div class="text-gray-600 mt-1">Support</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section (unchanged) -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Everything your pharmacy needs</h2>
                <p class="text-lg text-gray-600">From the moment medicine arrives to the moment it reaches a patient — MATRIX has you covered.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1: Inventory -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Inventory Management</h3>
                    <p class="text-gray-600">Track every batch, expiry & stock level with FIFO precision.</p>
                </div>
                <!-- Feature 2: POS -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 21h6M12 21v-6"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sales (POS)</h3>
                    <p class="text-gray-600">Lightning-fast checkout designed for busy pharmacy counters.</p>
                </div>
                <!-- Feature 3: Suppliers -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Suppliers & Purchases</h3>
                    <p class="text-gray-600">Manage suppliers and record purchases that auto-update stock.</p>
                </div>
                <!-- Feature 4: Reports -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Reports & Analytics</h3>
                    <p class="text-gray-600">Beautiful dashboards revealing sales, profit, and trends.</p>
                </div>
                <!-- Feature 5: User Roles -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">User Roles</h3>
                    <p class="text-gray-600">Admin, Pharmacist & Cashier — each gets the right access.</p>
                </div>
                <!-- Feature 6: Smart Receipts -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Smart Receipts</h3>
                    <p class="text-gray-600">Print or share branded receipts in a single click.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW: About, Services, Contact Cards (central, well‑spaced) -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Learn More About MATRIX</h2>
                <p class="text-lg text-gray-600">Discover our story, services, and how to reach us</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- About Card -->
                <div class="bg-gray-50 rounded-2xl p-8 text-center transition-all hover:shadow-lg group">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:bg-matrix-green/20 transition">
                        <svg class="w-8 h-8 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">About Us</h3>
                    <p class="text-gray-600 mb-4">We build smart pharmacy tools for African healthcare providers, improving patient safety and operational efficiency.</p>
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-matrix-green font-medium hover:gap-3 transition-all">
                        Learn more <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                <!-- Services Card -->
                <div class="bg-gray-50 rounded-2xl p-8 text-center transition-all hover:shadow-lg group">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:bg-matrix-blue/20 transition">
                        <svg class="w-8 h-8 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Our Services</h3>
                    <p class="text-gray-600 mb-4">From inventory control to analytics, we provide a complete pharmacy management solution tailored to your needs.</p>
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-matrix-blue font-medium hover:gap-3 transition-all">
                        Explore services <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                <!-- Contact Card -->
                <div class="bg-gray-50 rounded-2xl p-8 text-center transition-all hover:shadow-lg group">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:bg-purple-200 transition">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Contact Us</h3>
                    <p class="text-gray-600 mb-4">Have questions? Our team is ready to help. Reach out via email, phone, or our contact form.</p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-purple-600 font-medium hover:gap-3 transition-all">
                        Get in touch <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action (buttons improved with gradient & lift) -->
    <section class="py-16 bg-gradient-to-r from-matrix-green to-matrix-blue text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to modernize your pharmacy?</h2>
            <p class="text-xl mb-8 opacity-95">Join progressive pharmacies using MATRIX to serve patients faster and run smarter operations.</p>
            @guest
                <a href="{{ route('register') }}" class="inline-block bg-white text-matrix-green px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                    Start Free Trial
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="inline-block bg-white text-matrix-green px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                    Go to Dashboard
                </a>
            @endguest
        </div>
    </section>
@endsection
