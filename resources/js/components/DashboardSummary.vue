<script setup lang="ts">
type Summary = {
  totalUsers: number
  totalOrders: number
  totalRevenue: number
  usersTrendPct?: number
  ordersTrendPct?: number
  revenueTrendPct?: number
  usersHistory?: number[]
  ordersHistory?: number[]
  revenueHistory?: number[]
}

const props = withDefaults(defineProps<{
  summary: Summary
  loading?: boolean
  locale?: string
  currency?: string
}>(), {
  loading: false,
  locale: 'en-US',
  currency: 'USD',
})

const formatRevenue = (value: number) =>
  new Intl.NumberFormat(props.locale, {
    style: 'currency',
    currency: props.currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(value)

const formatNumber = (value: number) =>
  new Intl.NumberFormat(props.locale).format(value)

/** tiny sparkline path (no deps) */
function sparkPath(values?: number[], width = 120, height = 32) {
  if (!values || values.length === 0) return ''
  const min = Math.min(...values)
  const max = Math.max(...values)
  const span = Math.max(1, max - min)
  const stepX = width / Math.max(1, values.length - 1)

  return values.map((v, i) => {
    const x = i * stepX
    const y = height - ((v - min) / span) * height
    return `${i === 0 ? 'M' : 'L'}${x.toFixed(1)},${y.toFixed(1)}`
  }).join(' ')
}

const trendClass = (v?: number) =>
  v == null ? '' : v >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'
</script>

<template>
  <div class="grid gap-6 md:grid-cols-3" role="region" aria-label="Dashboard summary">
    <!-- USERS -->
    <article
      class="group relative overflow-hidden rounded-2xl border border-transparent bg-white/80 p-6 shadow-xl ring-1 ring-black/5 backdrop-blur dark:bg-gray-800/80 transition
             focus-within:ring-2 focus-within:ring-indigo-400
             motion-safe:duration-300 motion-safe:hover:translate-y-[-2px]"
      tabindex="0"
      aria-label="Total users"
    >
      <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-700/40 dark:to-gray-900/40" />
      <div class="relative z-10 flex items-start justify-between">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-300">
            <svg width="24" height="24" viewBox="0 0 24 24" class="opacity-80" aria-hidden="true">
              <path fill="currentColor" d="M16 13c2.761 0 5 2.239 5 5v1h-2v-1a3 3 0 0 0-3-3h-7a3 3 0 0 0-3 3v1H4v-1c0-2.761 2.239-5 5-5h7Zm-7-2a4 4 0 1 1 0-8a4 4 0 0 1 0 8Zm9.5-1a3.5 3.5 0 1 1 0-7a3.5 3.5 0 0 1 0 7Z"/>
            </svg>
          </span>
          <p class="text-sm font-medium text-gray-600 dark:text-gray-300 uppercase tracking-wide">Total Users</p>
        </div>
        <div v-if="props.summary.usersTrendPct != null"
             class="text-xs font-semibold px-2 py-1 rounded-lg bg-emerald-500/10 dark:bg-emerald-400/10"
             :class="trendClass(props.summary.usersTrendPct)"
             :aria-label="`Users trend ${props.summary.usersTrendPct >= 0 ? 'up' : 'down'} ${Math.abs(props.summary.usersTrendPct)} percent`">
          <span v-if="props.summary.usersTrendPct >= 0">▲</span>
          <span v-else>▼</span>
          {{ Math.abs(props.summary.usersTrendPct).toFixed(1) }}%
        </div>
      </div>

      <div class="relative z-10 mt-4">
        <span class="block text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">
          <span class="bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-400 dark:to-indigo-400 bg-clip-text text-transparent">
            {{ formatNumber(props.summary.totalUsers) }}
          </span>
        </span>
      </div>

      <svg v-if="props.summary.usersHistory?.length" class="relative z-10 mt-4 h-8 w-full" viewBox="0 0 120 32" preserveAspectRatio="none" aria-hidden="true">
        <path
          :d="sparkPath(props.summary.usersHistory)"
          class="stroke-indigo-500 sparkline-path"
          stroke-width="2"
          fill="none"
          pathLength="100"
        />
      </svg>

      <div v-if="props.loading" class="absolute inset-0 z-20 bg-white/60 dark:bg-gray-900/50 backdrop-blur-sm">
        <div class="absolute inset-0 animate-pulse">
          <div class="mx-6 mt-14 h-8 rounded bg-gray-200 dark:bg-gray-700"></div>
        </div>
      </div>
    </article>

    <!-- ORDERS -->
    <article
      class="group relative overflow-hidden rounded-2xl border border-transparent bg-white/80 p-6 shadow-xl ring-1 ring-black/5 backdrop-blur dark:bg-gray-800/80 transition
             focus-within:ring-2 focus-within:ring-indigo-400
             motion-safe:duration-300 motion-safe:hover:translate-y-[-2px]"
      tabindex="0"
      aria-label="Total orders"
    >
      <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-blue-50 to-green-50 dark:from-gray-700/40 dark:to-gray-900/40" />
      <div class="relative z-10 flex items-start justify-between">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-300">
            <svg width="24" height="24" viewBox="0 0 24 24" class="opacity-80" aria-hidden="true">
              <path fill="currentColor" d="M7 3h10a2 2 0 0 1 2 2v14l-7-3l-7 3V5a2 2 0 0 1 2-2Z"/>
            </svg>
          </span>
          <p class="text-sm font-medium text-gray-600 dark:text-gray-300 uppercase tracking-wide">Total Orders</p>
        </div>
        <div v-if="props.summary.ordersTrendPct != null"
             class="text-xs font-semibold px-2 py-1 rounded-lg bg-emerald-500/10 dark:bg-emerald-400/10"
             :class="trendClass(props.summary.ordersTrendPct)">
          <span v-if="props.summary.ordersTrendPct >= 0">▲</span>
          <span v-else>▼</span>
          {{ Math.abs(props.summary.ordersTrendPct).toFixed(1) }}%
        </div>
      </div>

      <div class="relative z-10 mt-4">
        <span class="block text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">
          <span class="bg-gradient-to-r from-green-600 to-blue-600 dark:from-green-400 dark:to-blue-400 bg-clip-text text-transparent">
            {{ formatNumber(props.summary.totalOrders) }}
          </span>
        </span>
      </div>

      <svg v-if="props.summary.ordersHistory?.length" class="relative z-10 mt-4 h-8 w-full" viewBox="0 0 120 32" preserveAspectRatio="none" aria-hidden="true">
        <path
          :d="sparkPath(props.summary.ordersHistory)"
          class="stroke-blue-500 sparkline-path"
          stroke-width="2"
          fill="none"
          pathLength="100"
        />
      </svg>

      <div v-if="props.loading" class="absolute inset-0 z-20 bg-white/60 dark:bg-gray-900/50 backdrop-blur-sm">
        <div class="absolute inset-0 animate-pulse">
          <div class="mx-6 mt-14 h-8 rounded bg-gray-200 dark:bg-gray-700"></div>
        </div>
      </div>
    </article>

    <!-- REVENUE -->
    <article
      class="group relative overflow-hidden rounded-2xl border border-transparent bg-white/80 p-6 shadow-xl ring-1 ring-black/5 backdrop-blur dark:bg-gray-800/80 transition
             focus-within:ring-2 focus-within:ring-indigo-400
             motion-safe:duration-300 motion-safe:hover:translate-y-[-2px]"
      tabindex="0"
      aria-label="Total revenue"
    >
      <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-yellow-50 to-rose-50 dark:from-gray-700/40 dark:to-gray-900/40" />
      <div class="relative z-10 flex items-start justify-between">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-300">
            <svg width="24" height="24" viewBox="0 0 24 24" class="opacity-80" aria-hidden="true">
              <path fill="currentColor" d="M3 3h2v18H3zM8 13h2v8H8zM13 9h2v12h-2zM18 5h2v16h-2z"/>
            </svg>
          </span>
          <p class="text-sm font-medium text-gray-600 dark:text-gray-300 uppercase tracking-wide">Total Revenue</p>
        </div>
        <div v-if="props.summary.revenueTrendPct != null"
             class="text-xs font-semibold px-2 py-1 rounded-lg bg-emerald-500/10 dark:bg-emerald-400/10"
             :class="trendClass(props.summary.revenueTrendPct)">
          <span v-if="props.summary.revenueTrendPct >= 0">▲</span>
          <span v-else>▼</span>
          {{ Math.abs(props.summary.revenueTrendPct).toFixed(1) }}%
        </div>
      </div>

      <div class="relative z-10 mt-4">
        <span class="block text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white">
          <span class="bg-gradient-to-r from-rose-600 to-amber-600 dark:from-rose-400 dark:to-amber-400 bg-clip-text text-transparent">
            {{ formatRevenue(props.summary.totalRevenue) }}
          </span>
        </span>
      </div>

      <svg v-if="props.summary.revenueHistory?.length" class="relative z-10 mt-4 h-8 w-full" viewBox="0 0 120 32" preserveAspectRatio="none" aria-hidden="true">
        <path
          :d="sparkPath(props.summary.revenueHistory)"
          class="stroke-amber-500 sparkline-path"
          stroke-width="2"
          fill="none"
          pathLength="100"
        />
      </svg>

      <div v-if="props.loading" class="absolute inset-0 z-20 bg-white/60 dark:bg-gray-900/50 backdrop-blur-sm">
        <div class="absolute inset-0 animate-pulse">
          <div class="mx-6 mt-14 h-8 rounded bg-gray-200 dark:bg-gray-700"></div>
        </div>
      </div>
    </article>
  </div>
</template>

<style scoped>
/* sparkline draw animation */
.sparkline-path {
  stroke-linecap: round;
  stroke-dasharray: 100;
  stroke-dashoffset: 100;
  animation: spark-draw 1000ms ease-out forwards;
}
/* staggered entry */
article:nth-child(1) .sparkline-path { animation-delay: 80ms; }
article:nth-child(2) .sparkline-path { animation-delay: 160ms; }
article:nth-child(3) .sparkline-path { animation-delay: 240ms; }

@keyframes spark-draw {
  to { stroke-dashoffset: 0; }
}

/* respect reduced motion */
@media (prefers-reduced-motion: reduce) {
  .sparkline-path {
    animation: none !important;
    stroke-dasharray: 0 !important;
    stroke-dashoffset: 0 !important;
  }
}
</style>
