<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import CreateSecretForm from "@/Pages/Secrets/CreateSecretForm.vue";
import SectionBorder from "@/Components/SectionBorder.vue";


</script>

<template>
    <AppLayout title="Create Secret">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create Secret
            </h2>
        </template>


        <div>
            <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
                <CreateSecretForm class="mt-10 sm:mt-0" />
                <SectionBorder />
            </div>
        </div>
    </AppLayout>
</template>
