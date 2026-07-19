<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Layout from '../../Layout.vue';
import { initials, memberColor } from '../../Support/members.js';

const props = defineProps({
  members: { type: Array, default: () => [] },
});

const page = usePage();
const path = computed(() => page.props.pagerlitePath);

const chain = ref(props.members.filter((member) => member.position !== null));
const orderDirty = ref(false);

watch(
  () => props.members,
  (members) => {
    chain.value = members.filter((member) => member.position !== null);
    orderDirty.value = false;
  },
);

const outside = computed(() =>
  props.members.filter(
    (member) => member.position === null && !chain.value.some((placed) => placed.id === member.id),
  ),
);

const move = (index, offset) => {
  const target = index + offset;
  if (target < 0 || target >= chain.value.length) return;

  const list = [...chain.value];
  [list[index], list[target]] = [list[target], list[index]];
  chain.value = list;
  orderDirty.value = true;
};

const add = (member) => {
  chain.value = [...chain.value, member];
  orderDirty.value = true;
};

const saveOrder = () =>
  router.put(
    `${path.value}/escalations/order`,
    { members: chain.value.map((member) => member.id) },
    { preserveScroll: true },
  );
</script>

<template>
  <Layout>
    <!-- Header -->
    <header class="flex flex-wrap gap-4 items-end justify-between mb-12">
      <div>
        <h1 class="text-2xl font-medium tracking-tight text-gray-900">Escalations</h1>
        <p class="text-sm text-gray-500 mt-1.5">Who gets paged next when an incident is not acknowledged in time.</p>
      </div>
      <button v-if="orderDirty" type="button"
        class="flex items-center justify-center gap-2 px-4 py-2.5 bg-zinc-900 text-white rounded-xl hover:bg-zinc-800 transition-all font-medium text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-1 cursor-pointer"
        @click="saveOrder">
        Save order
      </button>
    </header>

    <!-- Escalation Chain Section -->
    <div class="mb-14">
      <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">ESCALATION ORDER</h2>

      <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
        <table class="w-full text-left border-collapse">
          <tbody class="divide-y divide-gray-100">
            <tr v-if="chain.length === 0">
              <td class="py-10 px-5 text-center text-sm text-gray-400">
                No escalation chain yet — unacknowledged incidents will only page whoever is on call.
              </td>
            </tr>
            <tr v-for="(member, index) in chain" :key="member.id" class="hover:bg-gray-50/50 transition-colors group">
              <td class="py-3.5 px-5 w-12 text-sm text-gray-400 font-medium">{{ index + 1 }}</td>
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
              <td class="py-3.5 px-5">
                <span
                  class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-indigo-50 text-indigo-700 tracking-wider uppercase border border-indigo-100/50">Level
                  {{ index + 1 }}</span>
              </td>
              <td class="py-3.5 px-5 text-right whitespace-nowrap">
                <button type="button"
                  class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm disabled:opacity-30 enabled:cursor-pointer"
                  :disabled="index === 0" aria-label="Move up" @click="move(index, -1)">
                  ↑
                </button>
                <button type="button"
                  class="ml-1.5 w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm disabled:opacity-30 enabled:cursor-pointer"
                  :disabled="index === chain.length - 1" aria-label="Move down" @click="move(index, 1)">
                  ↓
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Outside The Chain Section -->
    <div v-if="outside.length > 0" class="flex-1 pb-14">
      <h2 class="text-xs font-semibold tracking-wider text-gray-400 mb-4">NOT IN THE CHAIN</h2>

      <div class="ring-1 ring-gray-100 rounded-2xl overflow-hidden bg-white shadow-sm">
        <table class="w-full text-left border-collapse">
          <tbody class="divide-y divide-gray-100">
            <tr v-for="member in outside" :key="member.id" class="hover:bg-gray-50/50 transition-colors">
              <td class="py-3.5 px-5">
                <div class="flex items-center gap-3">
                  <div class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-medium"
                    :style="{ backgroundColor: memberColor(member.id) }">
                    {{ initials(member.name) }}
                  </div>
                  <div>
                    <div class="text-sm text-gray-900">{{ member.name }}</div>
                    <div class="text-xs text-gray-500">{{ member.email }}</div>
                  </div>
                </div>
              </td>
              <td class="py-3.5 px-5 text-right whitespace-nowrap">
                <button type="button"
                  class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-medium hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer"
                  @click="add(member)">
                  Add to chain
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </Layout>
</template>
