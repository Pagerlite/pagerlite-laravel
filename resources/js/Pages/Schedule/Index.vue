<script setup>
import { computed, onMounted, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin, { Draggable } from '@fullcalendar/interaction';
import Layout from '../../Layout.vue';
import ConfirmModal from '../../Components/ConfirmModal.vue';
import Icon from '../../Components/Icon.vue';
import { initials, memberColor } from '../../Support/members.js';

const props = defineProps({
  shifts: { type: Array, default: () => [] },
  members: { type: Array, default: () => [] },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);
const firstError = computed(() => Object.values(page.props.errors ?? {})[0] ?? null);

const chipContainer = ref(null);

onMounted(() => {
  new Draggable(chipContainer.value, {
    itemSelector: '[data-member-id]',
    eventData: (el) => ({
      title: el.dataset.memberName,
      allDay: true,
      duration: { days: 1 },
      create: true,
    }),
  });
});

const formatShift = (value) =>
  new Date(value).toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric', timeZone: 'UTC' });

const duration = (shift) => {
  const hours = Math.round((new Date(shift.ends_at) - new Date(shift.starts_at)) / 36e5);

  if (hours >= 24) {
    const days = Math.round(hours / 24);

    return days === 1 ? '1 day' : `${days} days`;
  }

  return `${hours}h duration`;
};

const upcoming = computed(() =>
  props.shifts.filter((shift) => new Date(shift.ends_at) > new Date()).slice(0, 8),
);

const updateShift = (info) => {
  const start = info.event.start;
  const end = info.event.end ?? new Date(start.getTime() + 864e5);

  router.put(
    `${path.value}/shifts/${info.event.id}`,
    { starts_at: start.toISOString(), ends_at: end.toISOString() },
    { preserveScroll: true, onError: () => info.revert() },
  );
};

// The shift queued for removal, pending modal confirmation.
const removing = ref(null);

const removeShift = (shift) => {
  removing.value = { id: shift.id, name: shift.member?.name ?? 'this member' };
};

const confirmRemove = () => {
  router.delete(`${path.value}/shifts/${removing.value.id}`, { preserveScroll: true });
  removing.value = null;
};

const todayStart = new Date();
todayStart.setUTCHours(0, 0, 0, 0);

const calendarOptions = computed(() => ({
  plugins: [dayGridPlugin, interactionPlugin],
  // The whole schedule runs on UTC days: every member sees the same day
  // boundaries, and they match exactly what the server stores and validates.
  timeZone: 'UTC',
  // A rolling four-week grid: the first row is always the current week, so
  // today sits at the top instead of buried mid-month.
  initialView: 'dayGridRolling',
  views: {
    dayGridRolling: {
      type: 'dayGrid',
      duration: { weeks: 4 },
    },
  },
  height: 900,
  firstDay: 1,
  editable: true,
  droppable: true,
  dropConstraint: { start: todayStart.toISOString() },
  dayCellClassNames: (arg) => (arg.date < todayStart ? ['pagerlite-past'] : []),
  eventReceive: (info) => {
    const memberId = info.draggedEl.dataset.memberId;
    const start = info.event.start;
    const end = info.event.end ?? new Date(start.getTime() + 864e5);

    info.revert();

    router.post(
      `${path.value}/shifts`,
      { member_id: memberId, starts_at: start.toISOString(), ends_at: end.toISOString() },
      { preserveScroll: true },
    );
  },
  eventClick: (info) => {
    removing.value = { id: info.event.id, name: info.event.title };
  },
  eventDrop: updateShift,
  eventResize: updateShift,
  events: props.shifts.map((shift) => ({
    id: shift.id,
    title: shift.member?.name ?? '',
    start: shift.starts_at,
    end: shift.ends_at,
    allDay: true,
    backgroundColor: memberColor(shift.member_id),
  })),
}));
</script>

<template>
  <Layout>
    <!-- Header -->
    <header class="flex flex-wrap gap-4 items-end justify-between mb-12">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-gray-900">On-Call Schedules</h1>
        <p class="text-sm text-gray-500 mt-1.5">Manage team rotations and see who is currently available.</p>
      </div>
    </header>

    <!-- Member Picker -->
    <div class="mb-8">
      <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">SCHEDULING FOR</h2>
      <div v-if="members.length === 0" class="text-sm text-gray-400">
        No members yet — add one on the Members page first.
      </div>
      <div ref="chipContainer" class="flex flex-wrap gap-2.5">
        <div v-for="member in members" :key="member.id" :data-member-id="member.id" :data-member-name="member.name"
          class="flex items-center gap-2.5 px-3 py-2 rounded-xl border border-gray-200 bg-white text-sm font-medium text-gray-700 shadow-sm cursor-grab active:cursor-grabbing select-none hover:border-gray-300 transition-all">
          <span class="w-6 h-6 rounded-full text-white flex items-center justify-center text-[10px] font-medium"
            :style="{ backgroundColor: memberColor(member.id) }">
            {{ initials(member.name) }}
          </span>
          {{ member.name }}
        </div>
      </div>
      <p class="text-xs text-gray-500 mt-3">
        Drag a member onto a day to put them on call. Stretch the bar's edge sideways to cover more days — Monday to
        Sunday is one week-long shift. Drag a bar to move it, click it to remove it.
      </p>
    </div>

    <!-- Rejected Change Notice -->
    <div v-if="firstError" class="mb-4 p-4 rounded-xl border border-rose-200 bg-rose-50/60 text-sm text-rose-700">
      {{ firstError }}
    </div>

    <!-- Calendar -->
    <div class="mb-14 shrink-0 ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm p-4">
      <FullCalendar :options="calendarOptions" />
    </div>

    <!-- Upcoming Shifts Section -->
    <div class="flex-1 pb-14">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-xs font-semibold tracking-wider text-gray-400">UPCOMING SHIFTS</h2>
      </div>

      <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-gray-50/50 border-b border-gray-100">
              <th class="py-3 px-5 text-xs font-medium text-gray-500 w-1/3">Shift Time</th>
              <th class="py-3 px-5 text-xs font-medium text-gray-500 w-1/3">Responder</th>
              <th class="py-3 px-5 text-xs font-medium text-gray-500">Level</th>
              <th class="py-3 px-5 text-xs font-medium text-gray-500 text-right"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-if="upcoming.length === 0">
              <td colspan="4" class="py-10 px-5 text-center text-sm text-gray-400">
                No upcoming shifts — nobody will be paged.
              </td>
            </tr>
            <tr v-for="shift in upcoming" :key="shift.id" class="hover:bg-gray-50/50 transition-colors group">
              <td class="py-3.5 px-5">
                <div class="text-sm font-medium text-gray-900">{{ formatShift(shift.starts_at) }}</div>
                <div class="text-xs text-gray-500 mt-0.5">{{ duration(shift) }}</div>
              </td>
              <td class="py-3.5 px-5">
                <div class="flex items-center gap-3">
                  <div class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-medium"
                    :style="{ backgroundColor: memberColor(shift.member_id) }">
                    {{ initials(shift.member.name) }}
                  </div>
                  <span class="text-sm text-gray-900">{{ shift.member.name }}</span>
                </div>
              </td>
              <td class="py-3.5 px-5">
                <span
                  class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-indigo-50 text-indigo-700 tracking-wider uppercase border border-indigo-100/50">Primary</span>
              </td>
              <td class="py-3.5 px-5 text-right">
                <button type="button" title="Delete shift"
                  class="text-gray-400 hover:text-rose-500 opacity-0 group-hover:opacity-100 transition-all"
                  @click="removeShift(shift)">
                  <Icon name="menu-dots" class="text-lg" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <ConfirmModal :show="!!removing" title="Remove shift" :message="`Take ${removing?.name} off call for this shift?`"
      confirm-label="Remove" @confirm="confirmRemove" @cancel="removing = null" />
  </Layout>
</template>
