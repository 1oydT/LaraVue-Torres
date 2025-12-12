<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <Head title="Home" />
    
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900">Loyd Website</h1>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Welcome to Our Website</h2>
        <p class="text-lg text-gray-600 mb-8">
          We create simple and effective solutions for your needs.
        </p>
        
        <div class="space-x-4">
          <Link 
            :href="route('products')" 
            class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
          >
            View Products
          </Link>
          <Link 
            :href="route('contact')" 
            class="px-6 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50"
          >
            Contact Us
          </Link>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
      <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
          <p class="text-gray-500"> 2025 Loyd's Website all rights reserved.</p>
          <div class="space-x-4">
            <Link :href="route('about')" class="text-gray-600 hover:text-gray-900">About</Link>
            <Link :href="route('contact')" class="text-gray-600 hover:text-gray-900">Contact</Link>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>