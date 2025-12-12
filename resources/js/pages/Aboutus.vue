<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <Head title="About Us" />
    
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900">My Website</h1>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">About Us</h2>
        <p class="text-lg text-gray-600">
          Learn more about who we are and what we stand for.
        </p>
      </div>
      
      <div class="bg-white p-8 rounded-lg shadow">
        <div class="prose max-w-none">
          <h3 class="text-xl font-semibold text-gray-900 mb-4">Our Story</h3>
          <p class="text-gray-600 mb-6">
            Founded in 2025, we started with a simple goal: to create beautiful, functional websites that help businesses succeed online. 
            Our team of passionate developers and designers work together to deliver exceptional results for our clients.
          </p>
          
          <h3 class="text-xl font-semibold text-gray-900 mb-4">Our Mission</h3>
          <p class="text-gray-600 mb-6">
            We believe in creating digital experiences that are not only visually appealing but also user-friendly and accessible to everyone. 
            Our mission is to help businesses of all sizes establish a strong online presence.
          </p>
          
          <h3 class="text-xl font-semibold text-gray-900 mb-4">Why Choose Us?</h3>
          <ul class="list-disc pl-5 text-gray-600 space-y-2 mb-6">
            <li>Experienced team of developers and designers</li>
            <li>Custom solutions tailored to your needs</li>
            <li>Focus on quality and customer satisfaction</li>
            <li>Transparent communication and pricing</li>
          </ul>
          
          <div class="mt-8">
            <Link 
              :href="route('contact')" 
              class="inline-block px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
            >
              Get in Touch
            </Link>
          </div>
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