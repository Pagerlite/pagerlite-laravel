<script setup>
defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, required: true },
    message: { type: String, required: true },
    confirmLabel: { type: String, default: 'Remove' },
    danger: { type: Boolean, default: true },
});

defineEmits(['confirm', 'cancel']);
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-opacity duration-150"
            enter-from-class="opacity-0"
            leave-active-class="transition-opacity duration-100"
            leave-to-class="opacity-0"
        >
            <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-gray-900/40" @click="$emit('cancel')"></div>
                <div class="relative bg-white rounded-2xl shadow-xl ring-1 ring-gray-200/60 p-6 w-full max-w-sm">
                    <h3 class="font-medium text-gray-900">{{ title }}</h3>
                    <p class="text-sm text-gray-500 mt-2">{{ message }}</p>
                    <div class="flex justify-end gap-2.5 mt-6">
                        <button
                            type="button"
                            class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-600 text-sm font-medium hover:text-gray-900 hover:border-gray-300 transition-all shadow-sm cursor-pointer"
                            @click="$emit('cancel')"
                        >
                            Cancel
                        </button>
                        <button
                            type="button"
                            class="px-4 py-2 rounded-xl text-white text-sm font-medium transition-all shadow-sm cursor-pointer"
                            :class="danger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-zinc-900 hover:bg-zinc-800'"
                            @click="$emit('confirm')"
                        >
                            {{ confirmLabel }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
