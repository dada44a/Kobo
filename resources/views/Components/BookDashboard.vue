<script setup>
import { computed } from 'vue'

const props = defineProps({
    coverUrl: { type: String, default: 'https://placehold.co/120x160' },
    title: { type: String, default: 'Whenever Rain Remembers' },
    subtitle: { type: String, default: 'Incremental data was recorded on 6/21 00:00-24:00 (GMT+8)' },

    // Array of metrics to easily map over the stats grid
    metrics: {
        type: Array,
        default: () => [
            { label: 'Collections', value: '0', change: null, percentage: '0.0%', period: 'since previous day' },
            { label: 'Views', value: '149', change: '131', percentage: '0.0%', period: 'since previous day' },
            { label: 'Power Ranking', value: 'No.0', change: null, percentage: '0', period: 'since previous day' },
            { label: 'Chapters', value: '1', change: '1', percentage: '0.0%', period: 'since previous week' },
            { label: 'Words', value: '3.13k', change: '313', percentage: '0.0%', period: 'since previous day' }
        ]
    }
})

// Handles selection changes from the dropdown
function handleSelection(event) {
    console.log('Selected book:', event.target.value)
}
</script>

<template>
    <div class="card w-full bg-base-200 text-gray-200  shadow-xl rounded-2xl overflow-hidden">
        <div class="card-body p-6 md:p-8">

            <div class="flex flex-col md:flex-row md:items-start justify-between gap-6 pb-6">

                <div class="flex gap-4 items-start">
                    <img :src="coverUrl" :alt="title"
                        class="w-20 md:w-24 rounded-lg object-cover shadow-md aspect-[3/4]" />

                    <div class="flex flex-col gap-3">
                        <div>
                            <h2 class="text-xl md:text-2xl font-bold text-white tracking-wide">{{ title }}</h2>
                        </div>

                        <div class="flex gap-2">
                            <button
                                class="btn btn-sm  bg-primary text-white border-none normal-case rounded-xl px-3 font-semibold tracking-wide">
                                NEW CHAPTER
                            </button>
                            <button
                                class="btn btn-sm  bg-accent text-slate-300 border border-slate-700 normal-case rounded-xl px-3 font-semibold tracking-wide">
                                DETAIL
                            </button>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-auto">
                    <select @change="handleSelection"
                        class="select select-sm md:select-md w-full md:w-auto text-xs font-semibold   rounded-lg uppercase tracking-wider focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option selected>{{ title }}</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6 pt-6">
                <div v-for="(item, index) in metrics" :key="index" class="flex flex-col gap-1.5">
                    <span class="text-xs font-medium uppercase tracking-wider">{{ item.label }}</span>

                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl md:text-3xl font-bold text-white tracking-tight">{{ item.value }}</span>
                        <span v-if="item.change" class="inline-flex items-center text-xs font-medium text-emerald-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-0.5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                            </svg>
                            {{ item.change }}
                        </span>
                    </div>

                    <div class="mt-1">
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-base-200 ">
                            <span class="text-rose-500 mr-1 font-semibold">{{ item.percentage }}</span>
                            <span class="">{{ item.period }}</span>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>