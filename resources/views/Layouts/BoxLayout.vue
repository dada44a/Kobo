<script setup lang="ts">
import Sidebar from '../Components/Sidebar.vue';

</script>

<template>

    <div class="lg:flex">
        <Sidebar />
        <slot />
    </div>

</template>