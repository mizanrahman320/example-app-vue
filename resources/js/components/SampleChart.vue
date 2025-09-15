<script setup>
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  ArcElement,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
} from 'chart.js'

import { Pie, Line, Bar } from 'vue-chartjs'

// Register chart types
ChartJS.register(
  Title, Tooltip, Legend,
  ArcElement,
  CategoryScale, LinearScale, PointElement, LineElement, BarElement
)

// Example data (you can replace with API data)
const pieData = {
  labels: ['Red', 'Blue', 'Yellow'],
  datasets: [
    {
      label: 'Votes',
      data: [12, 19, 3],
      backgroundColor: ['#f87171', '#60a5fa', '#facc15'],
    },
  ],
}

const barData = {
  labels: ['Jan', 'Feb', 'Mar', 'Apr'],
  datasets: [
    {
      label: 'Revenue',
      data: [300, 500, 200, 700],
      backgroundColor: '#34d399',
    },
  ],
}

const lineData = {
  labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
  datasets: [
    {
      label: 'Visitors',
      data: [150, 200, 250, 220, 300],
      borderColor: '#6366f1',
      tension: 0.3,
    },
  ],
}
</script>

<template>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-4">
    <div class="bg-white p-4 rounded-xl shadow">
      <h2 class="font-bold mb-2">Pie Chart</h2>
      <Pie :data="pieData" />
    </div>

    <div class="bg-white p-4 rounded-xl shadow">
      <h2 class="font-bold mb-2">Bar Chart</h2>
      <Bar :data="barData" />
    </div>

    <div class="bg-white p-4 rounded-xl shadow">
      <h2 class="font-bold mb-2">Line Chart</h2>
      <Line :data="lineData" />
    </div>
  </div>
</template>
