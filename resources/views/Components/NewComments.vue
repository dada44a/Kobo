<script setup>
import { ref } from 'vue'

const activeTab = ref('INBOX')

defineProps({
  notifications: {
    type: Array,
    default: () => [
      { category: 'Contract', content: null, time: null },
      { category: 'Announcement', content: '⚔️ Meet Our New Contracted Male-Lead Authors "٩(๑`^´๑)۶"', time: '11 days ago' },
      { category: 'Gifts', content: null, time: null },
      { category: 'System', content: 'Chapter published Notice', time: '15 hours ago' },
      { category: 'Academy', content: 'Here lies the start of your love story...', time: '14 days ago' },
      { category: 'Updates', content: null, time: null }
    ]
  }
})
</script>

<template>
  <div class="card w-full border border-neutral rounded-2xl shadow-xl">
    <div class="card-body p-6 md:p-8 min-h-[420px] flex flex-col">
      
      <div class="flex items-center justify-between border-b border-neutral pb-2 mb-4">
        <div class="flex gap-6 text-sm font-bold tracking-wider">
          <button 
            @click="activeTab = 'NEWS'" 
            class="pb-3 transition-all duration-150"
            :class="activeTab === 'NEWS' ? 'text-white border-b-2 border-blue-500' : 'text-slate-500 hover:text-slate-300'"
          >
            NEWS
          </button>
          <button 
            @click="activeTab = 'INBOX'" 
            class="pb-3 transition-all duration-150"
            :class="activeTab === 'INBOX' ? 'text-white border-b-2 border-primary' : 'text-slate-500 hover:text-slate-300'"
          >
            INBOX
          </button>
        </div>
        
        <a href="#" class="text-xs font-bold text-primary hover:text-primary flex items-center gap-1 uppercase tracking-wider transition-colors">
          See All
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
          </svg>
        </a>
      </div>

      <div class="flex-1 flex flex-col justify-between gap-4 overflow-y-auto pr-1">
        <div 
          v-for="(item, index) in notifications" 
          :key="index" 
          class="flex justify-between items-start gap-4 group cursor-pointer py-1"
        >
          <div class="flex flex-col gap-1 max-w-[75%]">
            <h4 class="text-base font-semibold text-white group-hover:text-secondary transition-colors duration-150">
              {{ item.category }}
            </h4>
            <p v-if="item.content" class="text-xs text-gray-300 line-clamp-1 leading-relaxed tracking-wide">
              {{ item.content }}
            </p>
          </div>

          <span v-if="item.time" class="text-xs text-gray-400 font-medium whitespace-nowrap pt-0.5 shrink-0">
            {{ item.time }}
          </span>
        </div>
      </div>

    </div>
  </div>
</template>