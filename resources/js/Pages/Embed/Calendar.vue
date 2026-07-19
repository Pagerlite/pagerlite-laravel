<script setup>
import { computed } from 'vue';
import { usePoll } from '@inertiajs/vue3';
import FullCalendar from '@fullcalendar/vue3';
import { calendarDefaults } from '../../Support/calendar.js';
import { initials, memberColor } from '../../Support/members.js';

const props = defineProps({
  shifts: { type: Array, default: () => [] },
});

// Embeds sit in iframes nobody refreshes — poll so schedule changes show
// up on their own.
usePoll(30000, { only: ['shifts'] });

// One legend entry per member that appears on the calendar.
const legend = computed(() => {
  const members = new Map();

  props.shifts.forEach((shift) => members.set(shift.member.id, shift.member));

  return [...members.values()];
});

const calendarOptions = computed(() => calendarDefaults(props.shifts));
</script>

<template>
  <div class="min-h-screen bg-white p-4 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <h1 class="text-sm font-medium text-gray-900">On-call schedule</h1>
      <div class="flex flex-wrap gap-2">
        <div v-for="member in legend" :key="member.id"
          class="flex items-center gap-1.5 px-2 py-1 rounded-lg border border-gray-100 bg-gray-50/50 text-xs text-gray-700">
          <span class="w-4 h-4 rounded-full text-white flex items-center justify-center text-[8px] font-medium"
            :style="{ backgroundColor: memberColor(member.id) }">
            {{ initials(member.name) }}
          </span>
          {{ member.name }}
        </div>
      </div>
    </div>
    <FullCalendar :options="calendarOptions" />
  </div>
</template>
