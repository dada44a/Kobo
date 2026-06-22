<script setup>
import { ref } from 'vue'

const selectedPeriod = ref('YESTERDAY')

defineProps({
    completionRate: { type: String, default: '100.0%' },
    averageWords: { type: String, default: '1.29K' }
})
</script>

<template>
    <div class="card w-full  border border-neutral rounded-2xl shadow-xl">
        <div class="card-body p-6 md:p-8 flex flex-col justify-between min-h-[420px]">

            <h3 class="text-base font-bold text-white uppercase tracking-wider mb-4">
                Release Statistics
            </h3>

            <div class=" rounded-xl p-6 flex-1 flex flex-col justify-between">

                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <div
                            class="flex items-center gap-1.5 text-xs font-semibold  uppercase tracking-wider">
                            <span>Chapter Completion Rate</span>
                            <div class="tooltip tooltip-right cursor-pointer"
                                data-tip="Percentage of readers finishing chapters">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2.5" stroke="currentColor"
                                    class="w-3.5 h-3.5 text-slate-500 hover:text-slate-300 transition-colors">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                                </svg>
                            </div>
                        </div>

                        <select v-model="selectedPeriod"
                            class="select select-xs   text-slate-300 text-[10px] font-bold rounded px-2 tracking-wide focus:outline-none">
                            <option value="YESTERDAY">YESTERDAY</option>
                            <option value="WEEK">THIS WEEK</option>
                            <option value="MONTH">THIS MONTH</option>
                        </select>
                    </div>

                    <h1 class="text-4xl md:text-5xl font-semibold text-white tracking-tight">{{ completionRate }}</h1>
                </div>

                <div class="border-t border-neutral my-4"></div>

                <div class="flex flex-col gap-2 pb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider">
                        Average Words / Chapter
                    </span>
                    <h1 class="text-4xl md:text-5xl font-semibold text-white tracking-tight">{{ averageWords }}</h1>
                </div>

            </div>

        </div>
    </div>
</template>