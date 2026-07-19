<script setup>
import { usePoll } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import IncidentsTable from '../../Components/IncidentsTable.vue';
import Pagination from '../../Components/Pagination.vue';

defineProps({
    incidents: { type: Object, default: () => ({ data: [], links: [] }) },
});

// Keep the list fresh: new incidents and status changes appear without a
// manual refresh. Inertia throttles this while the tab is in the background.
usePoll(10000, { only: ['incidents'] });
</script>

<template>
    <Layout>
        <!-- Header -->
        <header class="flex flex-wrap gap-4 items-end justify-between mb-12">
            <div>
                <h1 class="text-2xl font-medium tracking-tight text-gray-900">Incidents</h1>
                <p class="text-sm text-gray-500 mt-1.5">The full incident history, newest first.</p>
            </div>
        </header>

        <div class="flex-1 pb-14">
            <IncidentsTable :incidents="incidents.data" />
            <Pagination :links="incidents.links" />
        </div>
    </Layout>
</template>
