<script setup lang="ts">
import AppLayout from '../../layouts/AppLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import ProductForm from './_productform.vue'
import { route } from 'ziggy-js'
const props = defineProps<{
  product: {
    id: number
    sku: string
    name: string
    description: string | null
    price: number
    stock: number
    is_active: boolean
  }
}>()

const form = useForm({
  sku: props.product.sku,
  name: props.product.name,
  description: props.product.description,
  price: props.product.price,
  stock: props.product.stock,
  is_active: props.product.is_active,
})

function submit() {
  form.put(route('products.update', props.product.id))
}
</script>

<template>
  <Head title="Edit Product" />
  <AppLayout>
    <div class="p-6 space-y-6">
      <h1 class="text-2xl font-bold">Edit Product</h1>

      <ProductForm
        :modelValue="form"
        @update:modelValue="v => Object.assign(form, v)"
        :errors="form.errors"
        :processing="form.processing"
        submit-label="Update"
        @submit="submit"
      />
    </div>
  </AppLayout>
</template>
