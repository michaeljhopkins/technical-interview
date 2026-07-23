<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    secret: { type: Object, required: true },
});
</script>

<template>
    <AppLayout title="Secret">
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <pre class="whitespace-pre-wrap break-words text-gray-800">{{ props.secret.message }}</pre>
                    <div class="mt-6">
                        <Link href="/secrets" class="text-indigo-600 hover:underline">Back to Secrets</Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
