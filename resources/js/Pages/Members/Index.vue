<script setup>
import { computed, ref } from 'vue';
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import ConfirmModal from '../../Components/ConfirmModal.vue';
import { initials, memberColor } from '../../Support/members.js';

defineProps({
    members: { type: Array, default: () => [] },
    removed: { type: Array, default: () => [] },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);

const form = useForm({ name: '', email: '' });

const addMember = () =>
    form.post(`${path.value}/members`, {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });

const pending = ref(null);

const remove = (member) => {
    pending.value = {
        title: 'Remove member',
        message: `Remove ${member.name}? They come off call from today onward. Their history is kept and you can restore them later.`,
        confirmLabel: 'Remove',
        danger: true,
        run: () => router.delete(`${path.value}/members/${member.id}`, { preserveScroll: true }),
    };
};

const restore = (member) => {
    pending.value = {
        title: 'Restore member',
        message: `Bring ${member.name} back? They return outside the escalation chain with their past shifts only.`,
        confirmLabel: 'Restore',
        danger: false,
        run: () => router.post(`${path.value}/members/${member.id}/restore`, {}, { preserveScroll: true }),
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
        <header class="flex flex-wrap gap-4 items-end justify-between mb-12">
            <div>
                <h1 class="text-2xl font-medium tracking-tight text-gray-900">Members</h1>
                <p class="text-sm text-gray-500 mt-1.5">The people PagerLite can page. Schedule and escalation live in their own pages.</p>
            </div>
        </header>

        <!-- Members Section -->
        <div class="mb-14">
            <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">ALL MEMBERS</h2>

            <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-gray-100">
                        <tr v-if="members.length === 0">
                            <td class="py-10 px-5 text-center text-sm text-gray-400">No members yet — add the first one below.</td>
                        </tr>
                        <tr v-for="member in members" :key="member.id" class="hover:bg-gray-50/50 transition-colors group">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-medium"
                                        :style="{ backgroundColor: memberColor(member.id) }">
                                        {{ initials(member.name) }}
                                    </div>
                                    <div>
                                        <Link :href="`${path}/members/${member.id}`"
                                            class="text-sm text-gray-900 hover:text-zinc-500 transition-colors">
                                            {{ member.name }}
                                        </Link>
                                        <div class="text-xs text-gray-500">{{ member.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-rose-500 text-xs font-medium hover:border-rose-200 hover:bg-rose-50/50 transition-all shadow-sm cursor-pointer"
                                    @click="remove(member)"
                                >
                                    Remove
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Member Section -->
        <div class="mb-14">
            <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">ADD MEMBER</h2>

            <form class="p-5 rounded-2xl border border-gray-100 bg-gray-50/50" @submit.prevent="addMember">
                <div class="flex flex-wrap gap-3">
                    <div class="flex-1 min-w-[180px]">
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="Name"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-gray-200 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-zinc-500/40 focus:border-zinc-400"
                        />
                        <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1.5">{{ form.errors.name }}</p>
                    </div>
                    <div class="flex-1 min-w-[220px]">
                        <input
                            v-model="form.email"
                            type="email"
                            placeholder="Email"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-gray-200 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-zinc-500/40 focus:border-zinc-400"
                        />
                        <p v-if="form.errors.email" class="text-xs text-rose-500 mt-1.5">{{ form.errors.email }}</p>
                    </div>
                    <button
                        type="submit"
                        class="px-4 py-2.5 bg-zinc-900 text-white rounded-xl hover:bg-zinc-800 transition-all font-medium text-sm shadow-sm h-fit disabled:opacity-60 enabled:cursor-pointer"
                        :disabled="form.processing"
                    >
                        Add member
                    </button>
                </div>
            </form>
        </div>

        <!-- Removed Members Section -->
        <div v-if="removed.length > 0" class="flex-1 pb-14">
            <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">REMOVED MEMBERS</h2>

            <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="member in removed" :key="member.id" class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3 opacity-60">
                                    <div class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-medium"
                                        :style="{ backgroundColor: memberColor(member.id) }">
                                        {{ initials(member.name) }}
                                    </div>
                                    <div>
                                        <Link :href="`${path}/members/${member.id}`"
                                            class="text-sm text-gray-900 hover:text-zinc-500 transition-colors">
                                            {{ member.name }}
                                        </Link>
                                        <div class="text-xs text-gray-500">{{ member.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-medium hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer"
                                    @click="restore(member)"
                                >
                                    Restore
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <ConfirmModal
            :show="!!pending"
            :title="pending?.title ?? ''"
            :message="pending?.message ?? ''"
            :confirm-label="pending?.confirmLabel ?? 'Confirm'"
            :danger="pending?.danger ?? true"
            @confirm="confirmPending"
            @cancel="pending = null"
        />
    </Layout>
</template>
