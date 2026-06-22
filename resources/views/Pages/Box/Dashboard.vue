<script setup>
import BookDashboard from '../../Components/BookDashboard.vue';
import Card from '../../Components/Card.vue';
import NewComments from '../../Components/NewComments.vue';
import ReleaseStatistics from '../../Components/ReleaseStatistics.vue';
import BoxLayout from '../../Layouts/BoxLayout.vue';

defineOptions({
    layout: BoxLayout
})

const news ="The Millbrook Public Library launched its new Tech Connect initiative this week, offering free one-on-one technology tutoring for residents over the age of 65. The program, which runs every Tuesday and Thursday, pairs senior citizens with volunteer student mentors to help them navigate smartphones, send emails, and access online health portals."
</script>
<template>
    <div class="p-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 my-6">
            <Card title="Local Library's 'Tech Connect' Program Bridges Digital Divide for Senior" type="news" :description="news"/>
            <Card title="Local Library's 'Tech Connect' Program Bridges Digital Divide for Senior" type="news" :description="news"/>
        </div>
        <BookDashboard/>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-6">
            <ReleaseStatistics/>
            <NewComments/>
        </div>
    </div>
</template>