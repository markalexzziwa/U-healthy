@extends('layouts.app')

@section('title', 'Contact Us - THE MATRIX Pharmacy')

@section('content')
    <div class="bg-white">
        <!-- Hero -->
        <div class="bg-gradient-to-r from-matrix-green to-matrix-blue text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Get in Touch</h1>
                <p class="text-xl max-w-2xl mx-auto">We’d love to hear from you. Reach out for support, sales, or partnership.</p>
            </div>
        </div>

        <div class="container mx-auto px-4 py-16">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Send us a message</h2>
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Subject</label>
                            <input type="text" name="subject" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green">
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-700 mb-2">Message</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green"></textarea>
                        </div>
                        <button type="submit" class="bg-gradient-to-r from-matrix-green to-matrix-blue text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg transition">Send Message</button>
                    </form>
                    <p class="text-xs text-gray-400 mt-4">* This is a demo form. For real inquiries, please email support@matrixpharmacy.com</p>
                </div>

                <!-- Contact Info & Map -->
                <div class="space-y-8">
                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Contact Information</h2>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-matrix-green mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <div><strong>Email</strong><br>support@matrixpharmacy.com<br>sales@matrixpharmacy.com</div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-matrix-green mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <div><strong>Phone</strong><br>+256 712 345 678<br>+256 773 456 789</div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-matrix-green mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <div><strong>Address</strong><br>Plot 123, Kampala Road<br>Kampala, Uganda</div>
                            </div>
                        </div>
                    </div>

                    <!-- Map placeholder (you can embed a real Google Map) -->
                    <div class="bg-gray-200 rounded-2xl h-64 flex items-center justify-center text-gray-500">
                        <div class="text-center">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span>Map view – Kampala, Uganda</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
