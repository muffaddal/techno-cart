<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <Head title="Welcome to TechCart" />
    
    <div class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-1/2 -left-1/2 w-full h-full bg-white/5 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-1/2 -right-1/2 w-full h-full bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s"></div>
        </div>

        <div class="relative min-h-screen flex flex-col items-center justify-center px-6 py-12">
            <!-- Hero Section -->
            <div class="max-w-4xl mx-auto text-center space-y-8">
                <!-- Logo/Icon -->
                <div class="flex justify-center mb-8">
                    <div class="relative">
                        <div class="absolute inset-0 bg-white/20 rounded-full blur-xl animate-pulse"></div>
                        <svg class="relative h-24 w-24 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Headline -->
                <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-tight">
                    Welcome to
                    <span class="block bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 to-pink-200 mt-2">
                        TechCart
                    </span>
                </h1>

                <!-- Subheadline -->
                <p class="text-xl md:text-2xl text-white/90 max-w-2xl mx-auto leading-relaxed">
                    Your favorite tech gadgets, delivered with a smile. 
                    <span class="font-semibold">Because adulting is hard enough</span> 
                    without hunting for the perfect gear.
                </p>

                <!-- Witty tagline -->
                <p class="text-lg text-white/80 italic">
                    "Shop smarter, not harder. Unless you're shopping for gifts. Then just panic-buy like the rest of us."
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center pt-8">
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="group relative px-8 py-4 bg-white text-indigo-600 rounded-full font-bold text-lg shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 w-64 overflow-hidden"
                    >
                        <span class="relative z-10 group-hover:opacity-0 transition-opacity duration-300">Sign In</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-yellow-200 to-pink-200 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="absolute inset-0 flex items-center justify-center text-indigo-900 font-bold text-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Let's Go! →
                        </span>
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-8 py-4 bg-transparent border-2 border-white text-white rounded-full font-bold text-lg hover:bg-white hover:text-indigo-600 transform hover:scale-105 transition-all duration-300 shadow-lg w-64"
                    >
                        Create Account
                    </Link>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-16">
                    <!-- Feature 1 -->
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 transform hover:scale-105 transition-all duration-300 hover:bg-white/20">
                        <div class="flex justify-center mb-4">
                            <svg class="h-12 w-12 text-yellow-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                        </div>
                        <h3 class="text-white font-bold text-xl mb-2">Lightning Fast</h3>
                        <p class="text-white/80">Shop at the speed of your WiFi (hopefully fast)</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 transform hover:scale-105 transition-all duration-300 hover:bg-white/20">
                        <div class="flex justify-center mb-4">
                            <svg class="h-12 w-12 text-green-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <h3 class="text-white font-bold text-xl mb-2">Secure & Safe</h3>
                        <p class="text-white/80">Your data is safer than your browser history</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 transform hover:scale-105 transition-all duration-300 hover:bg-white/20">
                        <div class="flex justify-center mb-4">
                            <svg class="h-12 w-12 text-pink-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </div>
                        <h3 class="text-white font-bold text-xl mb-2">Curated Selection</h3>
                        <p class="text-white/80">Only the good stuff. We promise.</p>
                    </div>
                </div>

                <!-- Footer tagline -->
                <div class="pt-12">
                    <p class="text-white/60 text-sm">
                        Built with Laravel 12, Vue 3, and an unhealthy amount of coffee ☕
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
