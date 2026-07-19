<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import Icon from '../../Components/Icon.vue';
import { shiftRange } from '../../Support/calendar.js';
import { initials, memberColor } from '../../Support/members.js';

const props = defineProps({
    member: { type: Object, required: true },
    onCallNow: { type: Boolean, default: false },
    shifts: { type: Array, default: () => [] },
    monthly: { type: Array, default: () => [] },
    timesPaged: { type: Number, default: 0 },
    incidentsInvolved: { type: Number, default: 0 },
    incidentsResolved: { type: Number, default: 0 },
    recentPages: { type: Array, default: () => [] },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);

const formatDate = (value) =>
    new Date(value).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });

const duration = (shift) => {
    const days = Math.round((new Date(shift.ends_at) - new Date(shift.starts_at)) / 864e5);

    return days === 1 ? '1 day' : `${days} days`;
};

const statusStyles = computed(() => page.props.statusStyles ?? {});

const daysThisMonth = computed(() => props.monthly.at(-1)?.days ?? 0);

const maxMonthlyDays = computed(() => Math.max(1, ...props.monthly.map((entry) => entry.days)));
</script>

<template>
    <Layout>
        <!-- Header -->
        <header class="mb-10">
            <Link :href="`${path}/members`"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-400 hover:text-gray-600 transition-colors mb-4">
                <Icon name="arrow-right" class="text-sm rotate-180" /> Back to members
            </Link>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full text-white flex items-center justify-center text-base font-medium"
                    :style="{ backgroundColor: memberColor(member.id) }">
                    {{ initials(member.name) }}
                </div>
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-medium tracking-tight text-gray-900">{{ member.name }}</h1>
                        <span v-if="member.deleted_at"
                            class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border bg-gray-50 text-gray-500 border-gray-200">
                            Removed
                        </span>
                        <span v-else-if="onCallNow"
                            class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border bg-emerald-50 text-emerald-700 border-emerald-100/50">
                            On call now
                        </span>
                        <span v-if="member.position"
                            class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border bg-indigo-50 text-indigo-700 border-indigo-100/50">
                            Level {{ member.position }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ member.email }}</p>
                </div>
            </div>
        </header>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
            <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-5">
                <div class="text-xs font-medium text-gray-500">On call this month</div>
                <div class="text-2xl font-medium tracking-tight text-gray-900 mt-1.5">
                    {{ daysThisMonth }} {{ daysThisMonth === 1 ? 'day' : 'days' }}
                </div>
            </div>
            <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-5">
                <div class="text-xs font-medium text-gray-500">Times paged</div>
                <div class="text-2xl font-medium tracking-tight text-gray-900 mt-1.5">{{ timesPaged }}</div>
            </div>
            <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-5">
                <div class="text-xs font-medium text-gray-500">Incidents resolved</div>
                <div class="text-2xl font-medium tracking-tight text-gray-900 mt-1.5">
                    {{ incidentsResolved }} <span class="text-sm text-gray-400 font-normal">of {{ incidentsInvolved }} paged for</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-14">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-10">
                <!-- Recent Pages -->
                <div>
                    <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">RECENTLY PAGED FOR</h2>
                    <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-100">
                                <tr v-if="recentPages.length === 0">
                                    <td class="py-10 px-5 text-center text-sm text-gray-400">
                                        {{ member.name }} has never been paged.
                                    </td>
                                </tr>
                                <tr v-for="event in recentPages" :key="event.id" class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-3.5 px-5">
                                        <Link :href="`${path}/incidents/${event.incident.id}`"
                                            class="text-sm font-medium text-gray-900 hover:text-zinc-500 transition-colors">
                                            {{ event.incident.title }}
                                        </Link>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            {{ event.type === 'escalated' ? 'Escalated to them' : 'Paged as on-call' }} ·
                                            {{ formatDate(event.created_at) }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border"
                                            :class="statusStyles[event.incident.status]">
                                            {{ event.incident.status }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Shift History -->
                <div>
                    <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">ON-CALL HISTORY</h2>
                    <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-100">
                                <tr v-if="shifts.length === 0">
                                    <td class="py-10 px-5 text-center text-sm text-gray-400">
                                        {{ member.name }} has never been on call.
                                    </td>
                                </tr>
                                <tr v-for="shift in shifts" :key="shift.id" class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-3.5 px-5">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ shiftRange(shift) }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ duration(shift) }}</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        <span v-if="new Date(shift.ends_at) <= new Date()" class="text-xs text-gray-400">Past</span>
                                        <span v-else-if="new Date(shift.starts_at) <= new Date()"
                                            class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border bg-emerald-50 text-emerald-700 border-emerald-100/50">
                                            Active
                                        </span>
                                        <span v-else class="text-xs text-gray-400">Upcoming</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Monthly Column -->
            <div>
                <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">DAYS ON CALL PER MONTH</h2>
                <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-5 space-y-4">
                    <div v-for="entry in monthly" :key="entry.month">
                        <div class="flex items-baseline justify-between mb-1.5">
                            <span class="text-sm text-gray-900">{{ entry.month }}</span>
                            <span class="text-xs text-gray-500">{{ entry.days }} {{ entry.days === 1 ? 'day' : 'days' }}</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all"
                                :style="{ width: `${(entry.days / maxMonthlyDays) * 100}%`, backgroundColor: memberColor(member.id) }" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>
