<script setup>
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

defineProps({
    incidents: { type: Array, default: () => [] },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);

const formatDate = (value) =>
    new Date(value).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });

const statusStyles = {
    open: 'bg-rose-50 text-rose-700 border-rose-100/50',
    acknowledged: 'bg-amber-50 text-amber-700 border-amber-100/50',
    resolved: 'bg-emerald-50 text-emerald-700 border-emerald-100/50',
};

const acknowledge = (incident) =>
    router.post(`${path.value}/incidents/${incident.id}/acknowledge`, {}, { preserveScroll: true });

const resolveIncident = (incident) =>
    router.post(`${path.value}/incidents/${incident.id}/resolve`, {}, { preserveScroll: true });
</script>

<template>
    <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="py-3 px-5 text-xs font-medium text-gray-500 w-1/2">Incident</th>
                    <th class="py-3 px-5 text-xs font-medium text-gray-500">Status</th>
                    <th class="py-3 px-5 text-xs font-medium text-gray-500 text-right"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr v-if="incidents.length === 0">
                    <td colspan="3" class="py-10 px-5 text-center text-sm text-gray-400">
                        No incidents yet. Quiet is good.
                    </td>
                </tr>
                <tr v-for="incident in incidents" :key="incident.id" class="hover:bg-gray-50/50 transition-colors group">
                    <td class="py-3.5 px-5">
                        <div class="text-sm font-medium text-gray-900">{{ incident.title }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">
                            <span v-if="incident.service">{{ incident.service }} · </span>{{ formatDate(incident.created_at) }}
                        </div>
                    </td>
                    <td class="py-3.5 px-5">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border" :class="statusStyles[incident.status]">
                            {{ incident.status }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <button
                            v-if="incident.status === 'open'"
                            type="button"
                            class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-medium hover:bg-indigo-700 transition-colors shadow-sm"
                            @click="acknowledge(incident)"
                        >
                            Acknowledge
                        </button>
                        <button
                            v-if="incident.status !== 'resolved'"
                            type="button"
                            class="ml-2 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-medium hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm"
                            @click="resolveIncident(incident)"
                        >
                            Resolve
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
