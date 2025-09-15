<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import SampleChart from '@/components/SampleChart.vue';
import DashboardSummary from '@/components/DashboardSummary.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

// Just sample static data
const summary = {
  totalUsers: 1234,
  totalOrders: 567,
  totalRevenue: 98765,
}
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Summary Cards (separated component) -->
            <DashboardSummary
                :summary="{
                    totalUsers: 1234,
                    usersTrendPct: 3.2,
                    usersHistory: [800, 950, 900, 1200, 1234],
                    totalOrders: 567,
                    ordersTrendPct: -1.8,
                    ordersHistory: [610, 590, 605, 570, 567],
                    totalRevenue: 98765,
                    revenueTrendPct: 4.5,
                    revenueHistory: [68000, 72000, 75000, 91000, 98765],
                }"
                :loading="false"
                locale="en-US"
                currency="USD"
            />
            
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">
                <SampleChart />
            </div>
        </div>
    </AppLayout>
</template>
