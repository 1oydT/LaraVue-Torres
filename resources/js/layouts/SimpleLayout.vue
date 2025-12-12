<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white shadow p-4 flex space-x-4">
            <Link :href="route('home')" class="text-gray-700 hover:text-blue-500 font-semibold">Home</Link>
            <Link :href="route('products')" class="text-gray-700 hover:text-blue-500 font-semibold">Products</Link>
            <Link :href="route('about')" class="text-gray-700 hover:text-blue-500 font-semibold">About Us</Link>
            <Link :href="route('contact')" class="text-gray-700 hover:text-blue-500 font-semibold">Contact</Link>
        </nav>

        <main>
            <slot />
        </main>
    </div>
</template>