<script setup lang="ts">
import AppLayout from '../../layouts/AppLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import ProductForm from './_productform.vue'
import { route } from 'ziggy-js'
const form = useForm({
  sku: '',
  name: '',
  description: '',
  price: 0,
  stock: 0,
  is_active: true,
})

function submit() {
  form.post(route('products.store'))
}
</script>

<template>
  <Head title="New Product" />
  <AppLayout>
    <div class="p-6 space-y-6">
      <h1 class="text-2xl font-bold">New Product</h1>

      <ProductForm
        :modelValue="form"
        @update:modelValue="v => Object.assign(form, v)"
        :errors="form.errors"
        :processing="form.processing"
        submit-label="Create"
        @submit="submit"
      />
    </div>
  </AppLayout>
</template>
