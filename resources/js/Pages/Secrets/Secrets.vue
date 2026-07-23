<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    secrets: { type: Array, default: () => [] },
});
</script>

<template>
    <AppLayout title="Secrets">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Secrets</h2>
                <Link href="/secrets/create" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Create Secret
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div v-if="props.secrets.length" class="p-6">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="secret in props.secrets" :key="secret.id" class="py-4 flex items-center justify-between gap-4">
                                <div class="text-sm text-gray-700 truncate" :title="secret.message">
                                    {{ secret.message }}
                                </div>
                                <div class="text-sm text-gray-700 truncate" :title="secret.uri">
                                    {{ secret.uri }}
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div v-else class="p-8 text-center text-gray-600">
                        <p class="mb-4">You have no secrets yet.</p>
                        <Link href="/secrets/create" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Create your first secret
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
