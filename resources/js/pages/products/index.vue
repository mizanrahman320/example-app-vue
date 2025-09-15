<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '../../layouts/AppLayout.vue'
import { ref, watch } from 'vue'
import { route } from 'ziggy-js'

type ProductListItem = {
  id: number
  sku: string
  name: string
  price: number
  stock: number
  is_active: boolean
  created_at: string
}

const props = defineProps<{
  items: {
    data: ProductListItem[],
    links: any[],
    current_page: number,
    last_page: number,
    per_page: number,
    total: number,
  },
  filters: {
    search?: string
    sortBy?: string
    sortDir?: string
  }
}>()

const search = ref(props.filters.search ?? '')
const sortBy = ref(props.filters.sortBy ?? 'created_at')
const sortDir = ref(props.filters.sortDir ?? 'desc')

watch([search, sortBy, sortDir], () => {
  router.get(route('products.index'), { search: search.value, sortBy: sortBy.value, sortDir: sortDir.value }, { preserveState: true, replace: true })
})

function toggleSort(col: string) {
  if (sortBy.value === col) {
    sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortBy.value = col
    sortDir.value = 'asc'
  }
}
</script>

<template>
  <Head title="Products" />
  <AppLayout>
    <div class="p-6 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Products</h1>
        <Link :href="route('products.create')" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">New Product</Link>
      </div>

      <div class="flex gap-3">
        <input v-model="search" type="text" placeholder="Search by name or SKU..."
               class="w-full md:w-80 rounded border px-3 py-2" />
      </div>

      <div class="overflow-x-auto rounded border">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-3 py-2 text-left">
                <button @click="toggleSort('sku')" class="font-medium">SKU</button>
              </th>
              <th class="px-3 py-2 text-left">
                <button @click="toggleSort('name')" class="font-medium">Name</button>
              </th>
              <th class="px-3 py-2 text-right">
                <button @click="toggleSort('price')" class="font-medium">Price</button>
              </th>
              <th class="px-3 py-2 text-right">
                <button @click="toggleSort('stock')" class="font-medium">Stock</button>
              </th>
              <th class="px-3 py-2 text-center">
                <button @click="toggleSort('is_active')" class="font-medium">Active</button>
              </th>
              <th class="px-3 py-2 text-left">
                <button @click="toggleSort('created_at')" class="font-medium">Created</button>
              </th>
              <th class="px-3 py-2"></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in props.items.data" :key="p.id" class="border-t">
              <td class="px-3 py-2">{{ p.sku }}</td>
              <td class="px-3 py-2">{{ p.name }}</td>
              <td class="px-3 py-2 text-right">{{ p.price.toFixed(2) }}</td>
              <td class="px-3 py-2 text-right">{{ p.stock }}</td>
              <td class="px-3 py-2 text-center">
                <span :class="p.is_active ? 'text-emerald-600' : 'text-rose-600'">
                  {{ p.is_active ? 'Yes' : 'No' }}
                </span>
              </td>
              <td class="px-3 py-2">{{ p.created_at }}</td>
              <td class="px-3 py-2 text-right space-x-2">
                <Link :href="route('products.edit', p.id)" class="text-indigo-600 hover:underline">Edit</Link>
                <Link as="button" method="delete" :href="route('products.destroy', p.id)" class="text-rose-600 hover:underline"
                      onclick="return confirm('Delete this product?')">Delete</Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- basic pagination -->
      <div class="flex items-center justify-between text-sm text-gray-600">
        <div>Total: {{ props.items.total }}</div>
        <div class="space-x-2">
          <Link v-for="l in props.items.links" :key="l.label" :href="l.url || '#'" v-html="l.label"
                :class="['px-2 py-1 rounded border', {'bg-indigo-600 text-white': l.active, 'opacity-50 pointer-events-none': !l.url}]"/>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
