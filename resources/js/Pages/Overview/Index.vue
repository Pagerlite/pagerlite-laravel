<script setup>
import { computed } from 'vue';
import { Link, usePage, usePoll } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import Icon from '../../Components/Icon.vue';
import IncidentsTable from '../../Components/IncidentsTable.vue';
import { shiftRange } from '../../Support/calendar.js';
import { initials, memberColor } from '../../Support/members.js';

const props = defineProps({
    incidents: { type: Array, default: () => [] },
    onCall: { type: Object, default: null },
    nextOnCall: { type: Object, default: null },
    onCallShift: { type: Object, default: null },
    nextShift: { type: Object, default: null },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);

// Keep the on-call cards and recent incidents live without a refresh.
usePoll(10000, { only: ['incidents', 'onCall', 'nextOnCall', 'onCallShift', 'nextShift'] });

const showNext = computed(
    () => props.nextOnCall && (!props.onCall || props.nextOnCall.id !== props.onCall.id),
);

</script>

<template>
    <Layout>
        <!-- Header -->
        <header class="flex flex-wrap gap-4 items-end justify-between mb-12">
            <div>
                <h1 class="text-2xl font-medium tracking-tight text-gray-900">Overview</h1>
                <p class="text-sm text-gray-500 mt-1.5">See who is on call and what needs attention.</p>
            </div>
        </header>

        <!-- Currently On-Call Section -->
        <div class="mb-14">
            <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">CURRENTLY ON-CALL</h2>

            <div v-if="onCall" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Primary Responder -->
                <div class="p-5 rounded-2xl border border-gray-100 bg-gray-50/50 flex items-start gap-4 hover:border-gray-200 transition-colors">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full text-white flex items-center justify-center font-medium shadow-sm ring-2 ring-white text-sm"
                            :style="{ backgroundColor: memberColor(onCall.id) }">
                            {{ initials(onCall.name) }}
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <Link :href="`${path}/members/${onCall.id}`"
                                class="font-medium text-gray-900 text-sm hover:text-zinc-500 transition-colors">
                                {{ onCall.name }}
                            </Link>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-indigo-50 text-indigo-700 tracking-wider uppercase border border-indigo-100/50">Primary</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">{{ onCall.email }}</p>
                        <p v-if="onCallShift" class="text-xs text-gray-400 mt-1">{{ shiftRange(onCallShift) }}</p>
                        <div class="flex items-center gap-2.5 mt-4">
                            <button type="button" class="relative group/tip flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer">
                                <Icon name="phone" class="text-sm" />
                                <span class="pointer-events-none absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2.5 py-1 rounded-lg bg-zinc-900 text-white text-[11px] font-medium whitespace-nowrap opacity-0 group-hover/tip:opacity-100 transition-opacity shadow-sm z-10">
                                    Notified via phone
                                </span>
                            </button>
                            <button type="button" class="relative group/tip flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer">
                                <Icon name="letter" class="text-sm" />
                                <span class="pointer-events-none absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2.5 py-1 rounded-lg bg-zinc-900 text-white text-[11px] font-medium whitespace-nowrap opacity-0 group-hover/tip:opacity-100 transition-opacity shadow-sm z-10">
                                    Notified via email
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Next Up -->
                <div v-if="showNext" class="p-5 rounded-2xl border border-gray-100 bg-gray-50/50 flex items-start gap-4 hover:border-gray-200 transition-colors">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full text-white flex items-center justify-center font-medium shadow-sm ring-2 ring-white text-sm"
                            :style="{ backgroundColor: memberColor(nextOnCall.id) }">
                            {{ initials(nextOnCall.name) }}
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <Link :href="`${path}/members/${nextOnCall.id}`"
                                class="font-medium text-gray-900 text-sm hover:text-zinc-500 transition-colors">
                                {{ nextOnCall.name }}
                            </Link>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-gray-200 text-gray-700 tracking-wider uppercase border border-gray-200">Next up</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">{{ nextOnCall.email }}</p>
                        <p v-if="nextShift" class="text-xs text-gray-400 mt-1">{{ shiftRange(nextShift) }}</p>
                        <div class="flex items-center gap-2.5 mt-4">
                            <button type="button" class="relative group/tip flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer">
                                <Icon name="phone" class="text-sm" />
                                <span class="pointer-events-none absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2.5 py-1 rounded-lg bg-zinc-900 text-white text-[11px] font-medium whitespace-nowrap opacity-0 group-hover/tip:opacity-100 transition-opacity shadow-sm z-10">
                                    Notified via phone
                                </span>
                            </button>
                            <button type="button" class="relative group/tip flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer">
                                <Icon name="letter" class="text-sm" />
                                <span class="pointer-events-none absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2.5 py-1 rounded-lg bg-zinc-900 text-white text-[11px] font-medium whitespace-nowrap opacity-0 group-hover/tip:opacity-100 transition-opacity shadow-sm z-10">
                                    Notified via email
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nobody On-Call Warning -->
            <div v-else class="p-5 rounded-2xl border border-amber-200 bg-amber-50/60 flex items-start gap-4">
                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex-shrink-0">
                    <Icon name="danger-triangle" class="text-sm" />
                </span>
                <div>
                    <h3 class="font-medium text-amber-900 text-sm">Nobody is on call</h3>
                    <p class="text-xs text-amber-700 mt-1">
                        Incidents will be recorded but nobody will be paged. Drag a member onto the
                        <Link :href="`${path}/schedule`" class="underline font-medium">schedule</Link> to cover this time.
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Incidents Section -->
        <div class="flex-1 pb-14">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xs font-semibold tracking-wider text-gray-400">RECENT INCIDENTS</h2>
                <Link :href="`${path}/incidents`" class="text-xs font-medium text-zinc-600 hover:text-zinc-900 transition-colors flex items-center gap-1.5">
                    View all
                    <Icon name="arrow-right" />
                </Link>
            </div>

            <IncidentsTable :incidents="incidents" />
        </div>
    </Layout>
</template>
