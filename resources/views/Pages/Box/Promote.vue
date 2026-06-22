<script setup lang="ts">
import { ref, computed } from 'vue';
import BoxLayout from '../../Layouts/BoxLayout.vue';

defineOptions({
    layout: BoxLayout
});

// Mock stories
const stories = [
    { id: 1, title: 'The Last Stitch' },
    { id: 2, title: 'I Accidentally Started a Love Consulting Club With Coldest Student' },
    { id: 3, title: 'Echoes of The Ordinary' }
];

// Active state
const selectedStoryId = ref(1);
const selectedSort = ref('Latest');
const activeTab = ref('PARAGRAPH COMMENTS'); // REVIEWS, COMMENTS, PARAGRAPH COMMENTS, MODERATOR

// Mock reviews/comments data for premium interactive experience
const mockData = ref({
    1: { // The Last Stitch
        'REVIEWS': [
            { id: 101, content: 'Absolutely loved the character depth! The pacing is a bit slow in the beginning but it picks up beautifully.', media: 'Review Rating: 4.8/5', action: 'Approved' },
            { id: 102, content: 'Amazing plot! The prose is extremely polished. Highly recommended for fantasy fans.', media: 'Review Rating: 5.0/5', action: 'Approved' }
        ],
        'COMMENTS': [
            { id: 201, content: 'Can\'t wait for the next chapter! Please release soon.', media: 'Chapter 3', action: 'Approved' },
            { id: 202, content: 'Wait, did he really do that? Oh my god!', media: 'Chapter 2', action: 'Approved' }
        ],
        'PARAGRAPH COMMENTS': [], // matching screenshot 2 "no data"
        'MODERATOR': [
            { id: 301, content: 'Flagged comment by reader_992: \"This sucks\". Reason: Negative feedback.', media: 'Chapter 1', action: 'Flagged' }
        ]
    },
    2: { // I Accidentally Started...
        'REVIEWS': [],
        'COMMENTS': [
            { id: 401, content: 'The title is so long but the comedy is gold!', media: 'Chapter 1', action: 'Approved' }
        ],
        'PARAGRAPH COMMENTS': [],
        'MODERATOR': []
    },
    3: { // Echoes of The Ordinary
        'REVIEWS': [
            { id: 501, content: 'A heartwarming slice-of-life book. Loved the ending.', media: 'Review Rating: 4.5/5', action: 'Approved' }
        ],
        'COMMENTS': [],
        'PARAGRAPH COMMENTS': [],
        'MODERATOR': []
    }
});

// Computed active tab content
const activeContentList = computed(() => {
    const bookData = mockData.value[selectedStoryId.value as keyof typeof mockData.value];
    if (!bookData) return [];
    return bookData[activeTab.value as keyof typeof bookData] || [];
});

// Action triggers
function handleDeleteComment(id: number) {
    if (confirm('Are you sure you want to delete this comment?')) {
        // Delete from mock data
        const bookData = mockData.value[selectedStoryId.value as keyof typeof mockData.value];
        if (bookData) {
            const list = bookData[activeTab.value as keyof typeof bookData];
            if (list) {
                const idx = list.findIndex(item => item.id === id);
                if (idx !== -1) {
                    list.splice(idx, 1);
                }
            }
        }
    }
}
</script>

<template>
    <div class="p-6 md:p-10 w-full min-h-screen text-slate-300">
        
        <!-- Header title / page indicator -->
        <div class="pb-6 mb-6 border-b border-slate-800/60">
            <h1 class="text-xl font-bold text-white tracking-wide">Promotion & Feedback Manager</h1>
            <p class="text-xs text-gray-400 mt-0.5">Manage reviews, general comments, paragraph comments, and moderator logs for your publications.</p>
        </div>

        <!-- Main Card matching other styles -->
        <div class="card w-full bg-base-200 border border-neutral rounded-2xl shadow-xl overflow-hidden">
            <div class="card-body p-6 md:p-8">
                
                <!-- Dropdown selectors matching Screenshot 2 -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 pb-4 border-b border-slate-800/40">
                    <!-- Book selector (left) -->
                    <div class="relative shrink-0 w-full sm:w-auto">
                        <select 
                            v-model="selectedStoryId" 
                            class="select select-sm select-bordered w-full sm:w-64 bg-[#181d28] border-slate-700/80 rounded-xl focus:border-blue-500 focus:outline-none text-white text-sm font-semibold tracking-wide"
                        >
                            <option v-for="story in stories" :key="story.id" :value="story.id">
                                {{ story.title }}
                            </option>
                        </select>
                    </div>

                    <!-- Sort selector (right) -->
                    <div class="relative shrink-0 w-full sm:w-auto">
                        <select 
                            v-model="selectedSort" 
                            class="select select-sm select-bordered w-full sm:w-32 bg-[#181d28] border-slate-700/80 rounded-xl focus:border-blue-500 focus:outline-none text-white text-xs font-semibold tracking-wide"
                        >
                            <option value="Latest">Latest</option>
                            <option value="Oldest">Oldest</option>
                            <option value="Most Liked">Most Liked</option>
                        </select>
                    </div>
                </div>

                <!-- Tabs header row matching Screenshot 2 -->
                <div class="flex border-b border-slate-800/80 overflow-x-auto custom-scrollbar pt-2">
                    <button 
                        v-for="tab in ['REVIEWS', 'COMMENTS', 'PARAGRAPH COMMENTS', 'MODERATOR']" 
                        :key="tab"
                        @click="activeTab = tab"
                        class="px-5 py-3.5 text-xs font-bold tracking-wider transition-all duration-150 relative whitespace-nowrap cursor-pointer hover:text-white"
                        :class="activeTab === tab ? 'text-white border-b-2 border-primary font-extrabold' : 'text-slate-400/90'"
                    >
                        {{ tab }}
                    </button>
                </div>

                <!-- Table Content Container -->
                <div class="overflow-x-auto w-full mt-2">
                    <table class="table w-full border-collapse">
                        
                        <!-- Table Headers -->
                        <thead>
                            <tr class="border-b border-slate-800/80 text-gray-300 text-xs font-bold uppercase tracking-wider">
                                <th class="bg-transparent pl-2 py-4 text-left font-semibold w-7/12">Content</th>
                                <th class="bg-transparent py-4 text-left font-semibold w-3/12">Media</th>
                                <th class="bg-transparent pr-2 py-4 text-right font-semibold w-2/12">Action</th>
                            </tr>
                        </thead>

                        <!-- Table Body for populated data -->
                        <tbody v-if="activeContentList.length > 0" class="text-slate-300 text-sm font-medium">
                            <tr 
                                v-for="item in activeContentList" 
                                :key="item.id"
                                class="border-b border-slate-800/40 last:border-none hover:bg-neutral/40 transition-colors duration-150"
                            >
                                <td class="bg-transparent pl-2 py-4 text-left font-medium leading-relaxed max-w-[400px]">
                                    <span class="text-white text-sm line-clamp-3">{{ item.content }}</span>
                                </td>
                                <td class="bg-transparent py-4 text-left text-xs font-semibold text-slate-400">
                                    {{ item.media }}
                                </td>
                                <td class="bg-transparent pr-2 py-4 text-right">
                                    <button 
                                        @click="handleDeleteComment(item.id)" 
                                        class="btn btn-xs bg-[#252b36] hover:bg-rose-950 hover:text-rose-400 text-slate-400 font-bold border border-slate-700/80 rounded-lg px-2.5 py-1 text-[11px] transition-colors"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>

                        <!-- Empty state / No data matching Screenshot 2 exactly -->
                        <tbody v-else>
                            <tr>
                                <td colspan="3" class="bg-transparent py-24 text-center">
                                    <div class="flex flex-col items-center justify-center gap-4 max-w-md mx-auto">
                                        <!-- No data icon/illustration -->
                                        <div class="w-16 h-16 rounded-full bg-[#181d28]/80 flex items-center justify-center border border-slate-800 text-slate-600 shadow-inner">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-4.03 9-9s-4.03-9-9-9-9 4.03-9 9 4.03 9 9 9zM18.75 11.25H5.25" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-widest mb-1.5">No Data</h3>
                                            <p class="text-xs text-slate-500 leading-relaxed font-medium">
                                                Only comments from the last 6 months are displayed, and you can switch to "by chapter" to view earlier historical comments.
                                            </p>
                                        </div>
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
/* Optional styling to ensure smooth custom scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    height: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #181d28;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #252b36;
    border-radius: 99px;
}
</style>
