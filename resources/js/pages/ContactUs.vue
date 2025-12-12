<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = ref({
  name: '',
  email: '',
  message: ''
});

const submit = () => {
  // In a real app, you would handle form submission here
  alert('Thank you for your message! We will get back to you soon.');
  form.value = { name: '', email: '', message: '' };
};
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <Head title="Contact Us" />
    
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-gray-900">My Website</h1>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Contact Us</h2>
        <p class="text-lg text-gray-600">
          Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
        </p>
      </div>
      
      <div class="bg-white p-8 rounded-lg shadow">
        <form @submit.prevent="submit" class="space-y-6">
          <div>09659045903
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input 
              type="text" 
              id="name" 
              v-model="form.name"
              required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
          </div>
          
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input 
              type="email" 
              id="email" 
              v-model="form.email"
              required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            >
          </div>
          
          <div>
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea 
              id="message" 
              rows="4"
              v-model="form.message"
              required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
            ></textarea>
          </div>
          
          <div class="flex justify-end">
            <button 
              type="submit"
              class="px-6 py-2 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
              Send Message
            </button>
          </div>
        </form>
        
        <div class="mt-12 pt-8 border-t border-gray-200">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Other ways to reach us</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <h4 class="text-sm font-medium text-gray-500">Email</h4>
              <p class="mt-1 text-base text-gray-700">cjloydtorres@gmail.com</p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500">Phone</h4>
              <p class="mt-1 text-base text-gray-700"></p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500">Address</h4>
              <p class="mt-1 text-base text-gray-700">
                123 Web Street<br>
                Muntinlupa, MNL 1776
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500">Hours</h4>
              <p class="mt-1 text-base text-gray-700">
                Monday - Friday<br>
                9:00 AM - 5:00 PM
              </p>
            </div>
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