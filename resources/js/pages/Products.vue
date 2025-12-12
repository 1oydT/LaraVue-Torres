<script setup>
import { Head, Link } from '@inertiajs/vue3';

const products = [
  {
    id: 1,
    name: 'Web Design',
    description: 'Beautiful, responsive websites tailored to your needs',
    price: 999.99
  },
  {
    id: 2,
    name: 'Web Development',
    description: 'Custom web applications built with modern technologies',
    price: 1999.99
  },
  {
    id: 3,
    name: 'SEO Optimization',
    description: 'Improve your website\'s visibility in search results',
    price: 499.99
  }
];
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <Head title="Products" />
    
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900">My Website</h1>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Products & Services</h2>
        <p class="text-lg text-gray-600">
          We offer a range of services to help your business grow online.
        </p>
      </div>
      
      <div class="grid gap-8 md:grid-cols-3">
        <div v-for="product in products" :key="product.id" class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ product.name }}</h3>
          <p class="text-blue-600 text-lg font-bold mb-4">${{ product.price.toFixed(2) }}</p>
          <p class="text-gray-600 mb-4">{{ product.description }}</p>
          <Link 
            :href="route('contact')" 
            class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
          >
            Get Started
          </Link>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
      <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
          <p class="text-gray-500"> 2025 My Website. All rights reserved.</p>
          <div class="space-x-4">
            <Link :href="route('about')" class="text-gray-600 hover:text-gray-900">About</Link>
            <Link :href="route('contact')" class="text-gray-600 hover:text-gray-900">Contact</Link>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>