<script setup>
import { computed } from 'vue'

const props = defineProps({
    title: String,
    description: String,
    type: String, // e.g., 'news', 'comment', 'alert'
    commentor: String | null
})

const typeBadgeColor = computed(() => {
    switch(props.type) {
        case 'news': return 'badge-secondary'
        case 'comment': return 'badge-success'
        default: return 'badge-ghost'
    }
})
</script>

<template>
    <!-- 
      - Replaced solid bg with a clean white/slate background (depending on dark mode)
      - Added light borders, a subtle shadow, and a smooth hover transition 
    -->
    <div class="card bg-base-100 border border-base-300 shadow-sm hover:shadow-md transition-all duration-200 ease-in-out compact">
        <div class="card-body p-4 sm:p-5 gap-1.5">
            
            <!-- Top Row: Title and Type Badge -->
            <div v-if="title || type" class="flex items-start justify-between gap-4">
                <h2 v-if="title" class="card-title text-sm sm:text-base font-semibold text-base-content leading-tight tracking-tight">
                    {{ title }}
                </h2>
                <!-- Small type indicator badge -->
                <span v-if="type" class="badge badge-sm font-medium capitalize shrink-0" :class="typeBadgeColor">
                    {{ type }}
                </span>
            </div>

            <!-- Description (Main Content) -->
            <!-- Changed text color to a softer gray for better typography hierarchy -->
            <p v-if="description" class="text-xs sm:text-sm text-base-content/70 leading-relaxed break-words line-clamp-3">
                {{ description }}
            </p>
            
        </div>
    </div>
</template>