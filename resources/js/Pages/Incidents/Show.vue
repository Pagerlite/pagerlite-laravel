<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage, usePoll } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import ConfirmModal from '../../Components/ConfirmModal.vue';
import Icon from '../../Components/Icon.vue';
import { initials, memberColor } from '../../Support/members.js';

const props = defineProps({
    incident: { type: Object, required: true },
    events: { type: Array, default: () => [] },
    actors: { type: Object, default: () => ({}) },
    timeout: { type: Number, default: 300 },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);

const formatDate = (value) =>
    new Date(value).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });

const statusStyles = computed(() => page.props.statusStyles ?? {});

// The timeline grows while an incident is live — poll so escalations and
// acknowledgements appear as they happen.
usePoll(10000, { only: ['incident', 'events', 'actors'] });

const actorName = (id) => props.actors[id] ?? `User #${id}`;

const eventPresentation = {
    created: { icon: 'danger-triangle', classes: 'bg-rose-50 text-rose-500' },
    notified: { icon: 'bell', classes: 'bg-indigo-50 text-indigo-500' },
    escalated: { icon: 'sort-from-bottom-to-top', classes: 'bg-purple-50 text-purple-500' },
    acknowledged: { icon: 'check-circle', classes: 'bg-amber-50 text-amber-500' },
    resolved: { icon: 'check-circle', classes: 'bg-emerald-50 text-emerald-500' },
};

const eventLabel = (event) => {
    switch (event.type) {
        case 'created':
            return 'Incident reported';
        case 'notified':
            return `${event.member?.name ?? 'The on-call member'} was paged`;
        case 'escalated':
            return `Escalated to ${event.member?.name ?? 'the next member in the chain'}`;
        case 'acknowledged':
            return `Acknowledged by ${actorName(event.actor_id)}`;
        default:
            return `Resolved by ${actorName(event.actor_id)}`;
    }
};

// The members paged so far, in escalation order: the on-call first, then
// every escalation step.
const paged = computed(() => {
    let level = 0;

    return props.events
        .filter((event) => ['notified', 'escalated'].includes(event.type) && event.member)
        .map((event) => ({
            ...event.member,
            key: event.id,
            level: event.type === 'notified' ? 'On call' : `Level ${++level}`,
            at: event.created_at,
        }));
});

const pending = ref(null);

const acknowledge = () => {
    pending.value = {
        title: 'Acknowledge incident',
        message: `Acknowledge “${props.incident.title}”? Escalation stops once someone acknowledges.`,
        confirmLabel: 'Acknowledge',
        run: () => router.post(`${path.value}/incidents/${props.incident.id}/acknowledge`, {}, { preserveScroll: true }),
    };
};

const resolveIncident = () => {
    pending.value = {
        title: 'Resolve incident',
        message: `Mark “${props.incident.title}” as resolved?`,
        confirmLabel: 'Resolve',
        run: () => router.post(`${path.value}/incidents/${props.incident.id}/resolve`, {}, { preserveScroll: true }),
    };
};

const confirmPending = () => {
    pending.value.run();
    pending.value = null;
};
</script>

<template>
    <Layout>
        <!-- Header -->
        <header class="mb-10">
            <Link :href="`${path}/incidents`"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-400 hover:text-gray-600 transition-colors mb-4">
                <Icon name="arrow-right" class="text-sm rotate-180" /> Back to incidents
            </Link>
            <div class="flex flex-wrap gap-4 items-start justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-medium tracking-tight text-gray-900">{{ incident.title }}</h1>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-medium tracking-wider uppercase border"
                            :class="statusStyles[incident.status]">
                            {{ incident.status }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1.5">
                        <span v-if="incident.service">{{ incident.service }} · </span>Reported {{ formatDate(incident.created_at) }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button v-if="incident.status === 'open'" type="button"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-sm cursor-pointer"
                        @click="acknowledge">
                        Acknowledge
                    </button>
                    <button v-if="incident.status !== 'resolved'" type="button"
                        class="px-4 py-2 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-medium hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer"
                        @click="resolveIncident">
                        Resolve
                    </button>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-14">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Message -->
                <div v-if="incident.message" class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-6">
                    <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-3">MESSAGE</h2>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ incident.message }}</p>
                </div>

                <!-- Event History -->
                <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-6">
                    <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-5">EVENT HISTORY</h2>
                    <ol class="space-y-5">
                        <li v-for="event in events" :key="event.id" class="flex items-start gap-3.5">
                            <span class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0"
                                :class="eventPresentation[event.type].classes">
                                <Icon :name="eventPresentation[event.type].icon" class="text-sm" />
                            </span>
                            <div class="flex-1 flex flex-wrap items-baseline justify-between gap-x-4">
                                <span class="text-sm text-gray-900">{{ eventLabel(event) }}</span>
                                <span class="text-xs text-gray-400">{{ formatDate(event.created_at) }}</span>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>

            <!-- Escalation Column -->
            <div class="space-y-6">
                <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-6">
                    <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">ESCALATION</h2>

                    <div v-if="incident.status === 'open'"
                        class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50/60 border border-amber-100 mb-4">
                        <Icon name="clock-circle" class="text-sm text-amber-500 mt-0.5 shrink-0" />
                        <p class="text-xs text-amber-700">
                            Waiting for an acknowledgement — the next member in the chain is paged every
                            {{ Math.round(timeout / 60) }} minutes.
                        </p>
                    </div>
                    <div v-else class="flex items-start gap-2.5 p-3 rounded-xl bg-emerald-50/60 border border-emerald-100 mb-4">
                        <Icon name="check-circle" class="text-sm text-emerald-500 mt-0.5 shrink-0" />
                        <p class="text-xs text-emerald-700">Escalation stopped — the incident was {{ incident.status }}.</p>
                    </div>

                    <p v-if="paged.length === 0" class="text-sm text-gray-400">Nobody has been paged yet.</p>
                    <ul v-else class="space-y-3">
                        <li v-for="member in paged" :key="member.key" class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-medium shrink-0"
                                :style="{ backgroundColor: memberColor(member.id) }">
                                {{ initials(member.name) }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm text-gray-900 truncate">{{ member.name }}</div>
                                <div class="text-xs text-gray-500">Paged {{ formatDate(member.at) }}</div>
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-indigo-50 text-indigo-700 tracking-wider uppercase border border-indigo-100/50 shrink-0">
                                {{ member.level }}
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Details -->
                <div class="ring-1 ring-gray-100 rounded-2xl bg-white shadow-sm p-6">
                    <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">DETAILS</h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Service</dt>
                            <dd class="text-gray-900 text-right">{{ incident.service ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Reported</dt>
                            <dd class="text-gray-900 text-right">{{ formatDate(incident.created_at) }}</dd>
                        </div>
                        <div v-if="incident.acknowledged_at" class="flex justify-between gap-4">
                            <dt class="text-gray-500">Acknowledged by</dt>
                            <dd class="text-gray-900 text-right">{{ actorName(incident.acknowledged_by_id) }}</dd>
                        </div>
                        <div v-if="incident.acknowledged_at" class="flex justify-between gap-4">
                            <dt class="text-gray-500">Acknowledged</dt>
                            <dd class="text-gray-900 text-right">{{ formatDate(incident.acknowledged_at) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="!!pending"
            :title="pending?.title ?? ''"
            :message="pending?.message ?? ''"
            :confirm-label="pending?.confirmLabel ?? 'Confirm'"
            :danger="false"
            @confirm="confirmPending"
            @cancel="pending = null"
        />
    </Layout>
</template>
