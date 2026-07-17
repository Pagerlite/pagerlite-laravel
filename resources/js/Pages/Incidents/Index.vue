<script setup>
import Layout from '../../Layout.vue';
import IncidentsTable from '../../Components/IncidentsTable.vue';
import Pagination from '../../Components/Pagination.vue';

defineProps({
    incidents: { type: Object, default: () => ({ data: [], links: [] }) },
});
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
