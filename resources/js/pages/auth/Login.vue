<!-- resources/js/Pages/Auth/Login.vue -->
<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import AnimatedDotsWavesBackground from '@/components/AnimatedDotsBackground.vue'

const form = useForm({ email:'', password:'', remember:false })
const submit = () => form.post('/login')
</script>

<template>
  <Head title="Log in" />
  <!-- Try different themes: 'ocean' | 'sunset' | 'aurora' | 'neon' | 'emerald' -->
  <AnimatedDotsWavesBackground theme="sunset" density="fine" speed="fast" :veil="1" :forceMotion="true" :waveCount="6" :waveSizeVmax="26" />

  <div class="relative min-h-screen z-10 flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white/85 dark:bg-gray-900/85 shadow-2xl ring-1 ring-black/5 backdrop-blur p-6">
      <h1 class="text-2xl font-bold text-center mb-6">Welcome back</h1>
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1" for="email">Email</label>
          <input id="email" v-model="form.email" type="email" required class="w-full rounded border px-3 py-2 bg-white/90 dark:bg-gray-800/80 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div>
          <label class="block text-sm font-medium mb-1" for="password">Password</label>
          <input id="password" v-model="form.password" type="password" required class="w-full rounded border px-3 py-2 bg-white/90 dark:bg-gray-800/80 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>
        <div class="flex items-center justify-between">
          <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" v-model="form.remember" /> Remember me
          </label>
          <a href="/forgot-password" class="text-sm text-indigo-600 hover:underline">Forgot password?</a>
        </div>
        <button type="submit" :disabled="form.processing" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 font-medium disabled:opacity-60">
          Log in
        </button>
      </form>
    </div>
  </div>
</template>
