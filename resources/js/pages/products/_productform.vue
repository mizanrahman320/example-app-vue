<script setup lang="ts">
import { reactive, watch } from 'vue'

type Product = {
  sku: string
  name: string
  description?: string | null
  price: number
  stock: number
  is_active: boolean
}

const props = defineProps<{
  modelValue: Product
  errors?: Record<string, string>
  processing?: boolean
  submitLabel?: string
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', v: Product): void
  (e: 'submit'): void
}>()

const form = reactive({ ...props.modelValue })

watch(() => props.modelValue, (v) => Object.assign(form, v))

function update<K extends keyof Product>(k: K, v: Product[K]) {
  (form[k] as any) = v
  emit('update:modelValue', form)
}
</script>

<template>
  <div class="grid gap-4 md:grid-cols-2">
    <div>
      <label class="block text-sm font-medium">SKU</label>
      <input
        class="mt-1 w-full rounded border px-3 py-2"
        v-model="form.sku"
        @input="update('sku', form.sku)"
        type="text" placeholder="SKU-001"
      />
      <p v-if="errors?.sku" class="text-sm text-red-600 mt-1">{{ errors?.sku }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium">Name</label>
      <input
        class="mt-1 w-full rounded border px-3 py-2"
        v-model="form.name"
        @input="update('name', form.name)"
        type="text" placeholder="Product name"
      />
      <p v-if="errors?.name" class="text-sm text-red-600 mt-1">{{ errors?.name }}</p>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium">Description</label>
      <textarea
        class="mt-1 w-full rounded border px-3 py-2"
        v-model="form.description"
        @input="update('description', form.description ?? '')"
        rows="3"
      />
      <p v-if="errors?.description" class="text-sm text-red-600 mt-1">{{ errors?.description }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium">Price</label>
      <input
        class="mt-1 w-full rounded border px-3 py-2"
        v-model.number="form.price"
        @input="update('price', Number(form.price) || 0)"
        type="number" min="0" step="0.01"
      />
      <p v-if="errors?.price" class="text-sm text-red-600 mt-1">{{ errors?.price }}</p>
    </div>

    <div>
      <label class="block text-sm font-medium">Stock</label>
      <input
        class="mt-1 w-full rounded border px-3 py-2"
        v-model.number="form.stock"
        @input="update('stock', Number(form.stock) || 0)"
        type="number" min="0"
      />
      <p v-if="errors?.stock" class="text-sm text-red-600 mt-1">{{ errors?.stock }}</p>
    </div>

    <div class="md:col-span-2 flex items-center gap-2">
      <input id="is_active" type="checkbox" v-model="form.is_active" @change="update('is_active', form.is_active)" />
      <label for="is_active" class="text-sm">Active</label>
      <p v-if="errors?.is_active" class="text-sm text-red-600 mt-1">{{ errors?.is_active }}</p>
    </div>

    <div class="md:col-span-2">
      <button
        class="inline-flex items-center rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 disabled:opacity-60"
        :disabled="processing"
        @click.prevent="emit('submit')"
      >
        {{ submitLabel ?? 'Save' }}
      </button>
    </div>
  </div>
</template>
