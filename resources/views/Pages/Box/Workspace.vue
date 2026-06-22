<script setup>
import BoxLayout from '../../Layouts/BoxLayout.vue';
import { Link } from '@inertiajs/vue3';

const emit = defineEmits(['createStory', 'exploreStory', 'openOptions'])

defineOptions({
    layout: BoxLayout
})

defineProps({
    stories: {
        type: Array,
        default: () => [
            {
                id: 1,
                title: 'The Last Stitch',
                coverUrl: 'https://placehold.co/90x120',
                state: 'Serializing',
                chapters: 3,
                words: '3,077',
                views: '129',
                collections: 0
            },
            {
                id: 2,
                title: 'I Accidentally Started a Love Consulting Club With Coldest Student',
                coverUrl: 'https://placehold.co/90x120',
                state: 'Serializing',
                chapters: 1,
                words: '334',
                views: '0',
                collections: 0
            },
            {
                id: 3,
                title: 'Echoes of The Ordinary',
                coverUrl: 'https://placehold.co/90x120',
                state: 'Completed',
                chapters: 23,
                words: '29,717',
                views: '1.6K',
                collections: 0
            }
        ]
    }
})
</script>

<template>
    <div class="p-10">
        <div class="card w-full  border border-neutral rounded-2xl shadow-xl">
            <div class="card-body p-6 md:p-8">

                <!-- Top Action Header Row -->
                <div
                    class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-slate-800/60">
                    <div>
                        <h3 class="text-lg font-bold text-white tracking-wide">Story Analytics</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Manage and monitor your active publications.</p>
                    </div>

                    <!-- Requested: Create A Story Button -->
                    <Link href="/stories/create"
                        class="btn btn-sm md:btn-md bg-primary hover:bg-primary/95 text-white border-none normal-case rounded-xl px-3 font-semibold tracking-wide flex items-center gap-1.5 shadow-lg shadow-blue-600/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Create A Story
                    </Link>
                </div>

                <!-- Responsive Table Container -->
                <div class="overflow-x-auto w-full mt-4 custom-scrollbar">
                    <table class="table w-full border-collapse">

                        <!-- Table Headers matching image_55af3f.png -->
                        <thead>
                            <tr
                                class="border-b border-slate-800/80 text-gray-300 text-xs font-semibold uppercase tracking-wider">
                                <th class="bg-transparent pl-2 py-4 font-semibold text-left">Stories</th>
                                <th class="bg-transparent py-4 font-semibold text-left">State</th>
                                <th class="bg-transparent py-4 font-semibold text-left">Chapters</th>
                                <th class="bg-transparent py-4 font-semibold text-left">Words</th>
                                <th class="bg-transparent py-4 font-semibold text-left">Views</th>
                                <th class="bg-transparent py-4 font-semibold text-left">Collections</th>
                                <th class="bg-transparent pr-2 py-4 font-semibold text-center">Operation</th>
                            </tr>
                        </thead>

                        <!-- Table Body Content -->
                        <tbody class="text-slate-300 text-sm font-medium">
                            <tr v-for="story in stories" :key="story.id"
                                class="border-b border-slate-800/50 last:border-none hover:bg-neutral transition-colors duration-150">
                                <!-- Stories (Cover image + Title) -->
                                <td class="bg-transparent pl-2 py-5 max-w-[280px] md:max-w-[340px]">
                                    <div class="flex items-center gap-4">
                                        <img :src="story.coverUrl" :alt="story.title"
                                            class="w-12 md:w-14 aspect-[3/4] rounded shadow-md object-cover border border-slate-800/80 shrink-0" />
                                        <span
                                            class="text-white font-semibold text-sm md:text-base leading-snug tracking-wide line-clamp-3">
                                            {{ story.title }}
                                        </span>
                                    </div>
                                </td>

                                <!-- State -->
                                <td class="bg-transparent py-5">
                                    <span class="whitespace-nowrap">{{ story.state }}</span>
                                </td>

                                <!-- Chapters -->
                                <td class="bg-transparent py-5 text-slate-200">
                                    {{ story.chapters }}
                                </td>

                                <!-- Words -->
                                <td class="bg-transparent py-5 text-slate-200">
                                    {{ story.words }}
                                </td>

                                <!-- Views -->
                                <td class="bg-transparent py-5 text-slate-200">
                                    {{ story.views }}
                                </td>

                                <!-- Collections -->
                                <td class="bg-transparent py-5 text-slate-200">
                                    {{ story.collections }}
                                </td>

                                <!-- Operation buttons matching image_55af3f.png -->
                                <td class="bg-transparent pr-2 py-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="emit('exploreStory', story.id)"
                                            class="btn btn-xs bg-warning  text-white font-bold border-none rounded-full px-3.5 tracking-wider text-[11px]">
                                            EXPLORE
                                        </button>
                                        <button @click="emit('openOptions', story.id)"
                                            class="btn btn-xs bg-[#252b36] hover:bg-[#313947] text-slate-300 font-extrabold border border-slate-700 rounded-full px-2.5 text-xs tracking-widest">
                                            •••
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped>
/* Optional: Prevents scrollbar visual clutter while maintaining swipe features on tables */
.custom-scrollbar::-webkit-scrollbar {
    height: 5px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #181d28;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #252b36;
    border-radius: 99px;
}
</style>