<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import BoxLayout from '../../Layouts/BoxLayout.vue';

defineOptions({
    layout: BoxLayout
});

// Form state
const bookName = ref('');
const storyType = ref('novel'); // novel or fan-fic
const leadingGender = ref(''); // male or female oriented
const genre = ref('');
const language = ref('English');
const synopsis = ref('');
const tagCategory = ref('');
const searchTags = ref('');
const abbreviation = ref('');
const length = ref('');
const writingContest = ref('');
const warningNotice = ref('');

// Cover upload state
const coverImageFile = ref<File | null>(null);
const coverImageUrl = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

// Success message/toast state
const showSuccessToast = ref(false);
const createdBookTitle = ref('');

// Computed values
const nameCharCount = computed(() => bookName.value.length);
const abbreviationCharCount = computed(() => abbreviation.value.length);

const genresForGender = computed(() => {
    if (!leadingGender.value) return [];
    if (leadingGender.value === 'male') {
        return ['Eastern Fantasy', 'Wuxia', 'Xianxia', 'Sci-Fi', 'Virtual Reality', 'Urban Life', 'History', 'Military'];
    } else {
        // female
        return ['Contemporary Romance', 'Ancient Romance', 'Fantasy Romance', 'Sci-Fi Romance', 'Mystery & Suspense', 'Teen Fiction'];
    }
});

// Trigger file input
function triggerUpload() {
    fileInput.value?.click();
}

// Handle file upload
function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        coverImageFile.value = file;
        coverImageUrl.value = URL.createObjectURL(file);
    }
}

// Validation and submit
function handleCreate() {
    if (!bookName.value) {
        alert('Book Name is required.');
        return;
    }
    if (!leadingGender.value) {
        alert('Leading Gender is required.');
        return;
    }
    if (!genre.value) {
        alert('Genre is required.');
        return;
    }

    createdBookTitle.value = bookName.value;
    showSuccessToast.value = true;
    
    // Auto hide toast and redirect to workspace after 3 seconds
    setTimeout(() => {
        showSuccessToast.value = false;
        router.visit('/workspace');
    }, 2500);
}
</script>

<template>
    <div class="p-6 md:p-10 w-full min-h-screen relative text-slate-300">
        
        <!-- Success Toast -->
        <div v-if="showSuccessToast" class="toast toast-top toast-center z-50">
            <div class="alert alert-success shadow-lg border border-success/30 rounded-xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-white">
                    <h3 class="font-bold">Story Created Successfully!</h3>
                    <div class="text-xs opacity-90">"{{ createdBookTitle }}" has been added. Redirecting...</div>
                </div>
            </div>
        </div>

        <!-- Back to Stories link matching the style -->
        <div class="mb-6 flex items-center">
            <Link href="/workspace" class="flex items-center gap-2 text-slate-400 hover:text-white transition-colors duration-150 group text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 transform group-hover:-translate-x-0.5 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Stories
            </Link>
        </div>

        <!-- Form card structure -->
        <div class="card w-full max-w-4xl bg-base-200 border border-neutral rounded-2xl shadow-2xl overflow-hidden mx-auto">
            <div class="card-body p-6 md:p-8">
                
                <!-- Main Header -->
                <div class="flex items-center gap-3 pb-6 border-b border-slate-800/80 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-primary">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">Novel Information</h2>
                </div>

                <!-- Form content grid -->
                <form @submit.prevent="handleCreate" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Left Column -->
                    <div class="flex flex-col gap-6">
                        
                        <!-- Book Name -->
                        <div class="form-control w-full">
                            <label class="label flex justify-between items-center mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">
                                    <span class="text-rose-500 mr-0.5">*</span> Book Name
                                </span>
                                <span class="text-xs text-blue-500 font-medium">{{ nameCharCount }}/70</span>
                            </label>
                            <input 
                                type="text" 
                                v-model="bookName" 
                                maxlength="70"
                                placeholder="Within 70 characters" 
                                class="input input-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                                required
                            />
                        </div>

                        <!-- Type -->
                        <div class="form-control w-full">
                            <label class="label mb-2">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">
                                    <span class="text-rose-500 mr-0.5">*</span> Type
                                </span>
                            </label>
                            <div class="flex items-center gap-6">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input 
                                        type="radio" 
                                        name="storyType" 
                                        value="novel" 
                                        v-model="storyType" 
                                        class="radio radio-primary radio-sm bg-[#181d28] border-slate-600" 
                                    />
                                    <span class="text-sm font-medium" :class="storyType === 'novel' ? 'text-white' : 'text-slate-400'">NOVEL</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input 
                                        type="radio" 
                                        name="storyType" 
                                        value="fan-fic" 
                                        v-model="storyType" 
                                        class="radio radio-primary radio-sm bg-[#181d28] border-slate-600" 
                                    />
                                    <span class="text-sm font-medium" :class="storyType === 'fan-fic' ? 'text-white' : 'text-slate-400'">FAN-FIC</span>
                                </label>
                            </div>
                        </div>

                        <!-- Leading Gender -->
                        <div class="form-control w-full">
                            <label class="label flex items-center gap-1.5 mb-2">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">
                                    <span class="text-rose-500 mr-0.5">*</span> Leading Gender
                                </span>
                                <div class="tooltip tooltip-right text-xs" data-tip="The target audience preference for your story.">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-500 cursor-pointer hover:text-slate-300">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                                    </svg>
                                </div>
                            </label>
                            <div class="flex items-center gap-6">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input 
                                        type="radio" 
                                        name="leadingGender" 
                                        value="male" 
                                        v-model="leadingGender" 
                                        class="radio radio-primary radio-sm bg-[#181d28] border-slate-600" 
                                    />
                                    <span class="text-sm font-medium" :class="leadingGender === 'male' ? 'text-white' : 'text-slate-400'">MALE ORIENTED</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input 
                                        type="radio" 
                                        name="leadingGender" 
                                        value="female" 
                                        v-model="leadingGender" 
                                        class="radio radio-primary radio-sm bg-[#181d28] border-slate-600" 
                                    />
                                    <span class="text-sm font-medium" :class="leadingGender === 'female' ? 'text-white' : 'text-slate-400'">FEMALE ORIENTED</span>
                                </label>
                            </div>
                        </div>

                        <!-- Genre -->
                        <div class="form-control w-full">
                            <label class="label mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">
                                    <span class="text-rose-500 mr-0.5">*</span> Genre
                                </span>
                            </label>
                            <select 
                                v-model="genre" 
                                class="select select-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                                :disabled="!leadingGender"
                                required
                            >
                                <option value="" disabled selected>Select</option>
                                <option v-for="g in genresForGender" :key="g" :value="g">{{ g }}</option>
                            </select>
                            <p v-if="!leadingGender" class="text-xs text-rose-500 mt-1.5 font-medium">
                                Please select leading gender first
                            </p>
                        </div>

                        <!-- Language -->
                        <div class="form-control w-full">
                            <label class="label mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Language</span>
                            </label>
                            <select 
                                v-model="language" 
                                class="select select-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                            >
                                <option value="English">English</option>
                                <option value="Spanish">Spanish</option>
                                <option value="French">French</option>
                                <option value="German">German</option>
                                <option value="Indonesian">Indonesian</option>
                            </select>
                        </div>

                        <!-- Book Cover -->
                        <div class="form-control w-full">
                            <label class="label flex items-center gap-1.5 mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Book Cover</span>
                                <div class="tooltip tooltip-right text-xs" data-tip="Click to upload a custom cover image (PNG, JPG, max 2MB).">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-500 cursor-pointer hover:text-slate-300">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                                    </svg>
                                </div>
                            </label>
                            
                            <input 
                                type="file" 
                                ref="fileInput" 
                                class="hidden" 
                                accept="image/*" 
                                @change="handleFileChange" 
                            />

                            <div 
                                @click="triggerUpload"
                                class="w-36 h-48 rounded-xl border-2 border-dashed border-slate-700 hover:border-blue-500/80 bg-[#181d28]/60 flex flex-col justify-center items-center gap-2 cursor-pointer transition-all duration-200 group overflow-hidden relative shadow-lg"
                            >
                                <template v-if="coverImageUrl">
                                    <img :src="coverImageUrl" class="w-full h-full object-cover" />
                                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex flex-col justify-center items-center gap-1 transition-opacity duration-150">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                        <span class="text-white text-xs font-semibold">Change Cover</span>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="w-14 h-14 rounded-lg bg-[#252b36] flex items-center justify-center text-slate-500 group-hover:text-primary transition-colors border border-slate-800">
                                        <!-- Mock W logo / Image Symbol -->
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-semibold text-slate-400 group-hover:text-white transition-colors uppercase tracking-wider">Upload Cover</span>
                                </template>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column -->
                    <div class="flex flex-col gap-6">
                        
                        <!-- Synopsis -->
                        <div class="form-control w-full">
                            <label class="label mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Synopsis</span>
                            </label>
                            <textarea 
                                v-model="synopsis" 
                                placeholder="Type something seriously, wonderful synopsis can attract more readers" 
                                class="textarea textarea-bordered w-full h-32 rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm leading-relaxed"
                            ></textarea>
                        </div>

                        <!-- Tag Category and Tags -->
                        <div class="form-control w-full gap-3">
                            <div>
                                <label class="label mb-1">
                                    <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Tag Category and Tags</span>
                                </label>
                                <select 
                                    v-model="tagCategory" 
                                    class="select select-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm mb-3"
                                >
                                    <option value="" disabled selected>Select category</option>
                                    <option value="romance">Romance & Relationships</option>
                                    <option value="magic">Magic & Cultivation</option>
                                    <option value="technology">Tech & Cyberpunk</option>
                                    <option value="historical">History & Lore</option>
                                </select>
                                <input 
                                    type="text" 
                                    v-model="searchTags" 
                                    placeholder="Search tags" 
                                    class="input input-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                                />
                            </div>
                            <p class="text-[11px] text-slate-400/90 leading-normal">
                                Before selecting a tag, please choose your target audience (male/female). Accurate tags may raise the chances of readers finding your work. 
                                <a href="#" class="text-blue-500 hover:underline inline-flex items-center gap-0.5 ml-1 font-semibold">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 inline">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                                    </svg>
                                    How to use the right tags?
                                </a>
                            </p>
                        </div>

                        <!-- Abbreviation -->
                        <div class="form-control w-full">
                            <label class="label flex justify-between items-center mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Abbreviation</span>
                                <span class="text-xs text-blue-500 font-medium">{{ abbreviationCharCount }}/15</span>
                            </label>
                            <input 
                                type="text" 
                                v-model="abbreviation" 
                                maxlength="15"
                                placeholder="Within 15 characters" 
                                class="input input-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                            />
                        </div>

                        <!-- Length -->
                        <div class="form-control w-full">
                            <label class="label flex items-center gap-1.5 mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Length</span>
                                <div class="tooltip tooltip-right text-xs" data-tip="Expected total word count range.">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-500 cursor-pointer hover:text-slate-300">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                                    </svg>
                                </div>
                            </label>
                            <select 
                                v-model="length" 
                                class="select select-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                            >
                                <option value="" disabled selected>Select</option>
                                <option value="short">Short Story (&lt; 20,000 words)</option>
                                <option value="medium">Novella (20,000 - 50,000 words)</option>
                                <option value="long">Novel (50,000+ words)</option>
                            </select>
                        </div>

                        <!-- Writing Contest -->
                        <div class="form-control w-full">
                            <label class="label mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Writing Contest</span>
                            </label>
                            <select 
                                v-model="writingContest" 
                                class="select select-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                            >
                                <option value="" disabled selected>Select</option>
                                <option value="none">Do not participate</option>
                                <option value="summer2026">Kobo Summer Writing Carnival 2026</option>
                                <option value="scifi">Sci-Fi Odyssey 2026</option>
                            </select>
                        </div>

                        <!-- Warning Notice -->
                        <div class="form-control w-full">
                            <label class="label mb-1">
                                <span class="label-text font-semibold text-slate-300 text-xs uppercase tracking-wider">Warning Notice</span>
                            </label>
                            <select 
                                v-model="warningNotice" 
                                class="select select-bordered w-full rounded-xl bg-[#181d28] border-slate-700/80 focus:border-blue-500 focus:outline-none text-white text-sm"
                            >
                                <option value="" disabled selected>Select</option>
                                <option value="none">No warning labels required</option>
                                <option value="violence">Graphic Violence / Gore</option>
                                <option value="sexual">Explicit / Mature Themes</option>
                                <option value="language">Strong Language</option>
                            </select>
                        </div>

                    </div>

                    <!-- Submit Button Row spanned on full width -->
                    <div class="md:col-span-2 pt-6 border-t border-slate-800/80 flex justify-start">
                        <button 
                            type="submit" 
                            class="btn bg-primary hover:bg-primary/90 text-white border-none normal-case rounded-xl px-8 py-3.5 font-bold tracking-wide shadow-lg shadow-blue-600/15 cursor-pointer"
                        >
                            CREATE
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</template>

<style scoped>
/* Tooltip styling overrides if needed, DaisyUI tooltips are used by default */
.input:disabled, .select:disabled {
    background-color: #11141c !important;
    border-color: #1e2530 !important;
    color: #4a5568 !important;
    cursor: not-allowed;
}
</style>
