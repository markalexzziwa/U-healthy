@extends('layouts.app')

@section('title', 'About Us - THE MATRIX Pharmacy')

@section('content')
    <div class="bg-white">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-matrix-green to-matrix-blue text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">About THE MATRIX</h1>
                <p class="text-xl max-w-2xl mx-auto">Revolutionizing pharmacy management for African healthcare providers</p>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="container mx-auto px-4 py-16">
            <div class="grid md:grid-cols-2 gap-12">
                <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Our Mission</h2>
                    <p class="text-gray-600 leading-relaxed">To empower pharmacies across Africa with smart, affordable technology that streamlines operations, ensures medication safety, and enhances patient care.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Our Vision</h2>
                    <p class="text-gray-600 leading-relaxed">A future where every pharmacy in Africa uses digital tools to deliver accurate, timely, and life-saving services to their communities.</p>
                </div>
            </div>
        </div>

        <!-- Story Section -->
        <div class="bg-gray-50 py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Our Story</h2>
                    <p class="text-gray-600 mb-4 leading-relaxed">Founded in 2024, THE MATRIX was born from a simple observation: many pharmacies in Africa still rely on manual stock books and paper invoices. This leads to stockouts, expired medicines reaching patients, and lost revenue.</p>
                    <p class="text-gray-600 mb-4 leading-relaxed">We built MATRIX to automate inventory management using FIFO (First‑In‑First‑Out), provide a blazing‑fast Point of Sale, and deliver real‑time analytics – all in one intuitive platform.</p>
                    <p class="text-gray-600 leading-relaxed">Today, hundreds of pharmacies trust MATRIX to reduce waste, increase efficiency, and focus on what matters: patient health.</p>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="container mx-auto px-4 py-16">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Our Core Values</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Reliability</h3>
                    <p class="text-gray-600">99.9% uptime, accurate stock tracking, and secure data.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Speed</h3>
                    <p class="text-gray-600">POS checkouts under 1 second, real‑time inventory updates.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">African Focus</h3>
                    <p class="text-gray-600">Built for local pharmacies, with local support and pricing.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
