<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Icon from './Components/Icon.vue';

const page = usePage();

const path = computed(() => page.props.pagerlitePath);
const section = computed(() => {
    for (const name of ['incidents', 'escalations', 'schedule', 'members']) {
        if (page.url.startsWith(`${path.value}/${name}`)) return name;
    }

    return 'overview';
});

const linkClasses = (active, muted = true) =>
    active
        ? 'flex items-center gap-3.5 px-3 py-2.5 text-gray-900 bg-white shadow-sm ring-1 ring-gray-200/60 rounded-xl text-sm font-medium relative'
        : `flex items-center gap-3.5 px-3 py-2.5 ${muted ? 'text-gray-500' : 'text-gray-600'} hover:text-gray-900 hover:bg-gray-100/80 rounded-xl text-sm font-medium transition-colors`;
</script>

<template>
    <div class="bg-[#F8F9FA] text-gray-900 h-screen flex overflow-hidden antialiased selection:bg-indigo-500/30">
        <!-- Sidebar -->
        <aside class="w-[280px] flex-shrink-0 flex flex-col h-full overflow-y-auto z-20">
            <!-- Logo -->
            <div class="h-24 flex items-center px-8">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-50 text-indigo-600">
                        <Icon name="asterisk" class="text-xl" />
                    </div>
                    <span class="font-semibold text-lg tracking-tight uppercase">PagerLite</span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-5 pb-8 space-y-9 mt-2">
                <!-- Main Group -->
                <ul class="space-y-1.5">
                    <li>
                        <Link :href="path" :class="linkClasses(section === 'overview')">
                            <Icon name="pie-chart-2" class="text-lg" />
                            Overview
                        </Link>
                    </li>
                    <li>
                        <Link :href="`${path}/incidents`" :class="linkClasses(section === 'incidents')">
                            <Icon name="danger-triangle" class="text-lg" />
                            Incidents
                        </Link>
                    </li>
                </ul>

                <!-- On-Call Group -->
                <div>
                    <h3 class="px-3 text-xs font-semibold text-gray-400 tracking-wider mb-3">ON-CALL</h3>
                    <ul class="space-y-1.5">
                        <li>
                            <Link :href="`${path}/escalations`" :class="linkClasses(section === 'escalations', false)">
                                <div class="flex items-center justify-center w-6 h-6 rounded bg-purple-100 text-purple-600">
                                    <Icon name="sort-from-bottom-to-top" class="text-sm" />
                                </div>
                                Escalations
                            </Link>
                        </li>
                        <li>
                            <Link :href="`${path}/schedule`" :class="linkClasses(section === 'schedule', false)">
                                <div class="flex items-center justify-center w-6 h-6 rounded bg-emerald-50 text-emerald-600">
                                    <Icon name="calendar-mark" class="text-sm" />
                                </div>
                                Schedules
                            </Link>
                        </li>
                        <li>
                            <Link :href="`${path}/members`" :class="linkClasses(section === 'members', false)">
                                <div class="flex items-center justify-center w-6 h-6 rounded bg-orange-100 text-orange-500">
                                    <Icon name="user" class="text-sm" />
                                </div>
                                Members
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main Content wrapper -->
        <main class="flex-1 my-4 mr-4 bg-white rounded-2xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.02)] ring-1 ring-gray-200/60 flex flex-col overflow-y-auto relative z-10">
            <div class="p-10 md:p-14 min-h-full flex flex-col max-w-5xl mx-auto w-full">
                <slot />
            </div>
        </main>
    </div>
</template>
