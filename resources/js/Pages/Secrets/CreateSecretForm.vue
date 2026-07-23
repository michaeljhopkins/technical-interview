<script setup>
import { useForm } from '@inertiajs/vue3';
import ActionMessage from '@/Components/ActionMessage.vue';
import FormSection from '@/Components/FormSection.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const form = useForm({
    message: '',
    expires_at: '',
});

const submit = () => {
    form.post(route('secrets.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <FormSection @submitted="submit">
        <template #title>
            Create Secret
        </template>

        <template #description>
            Create a secret with optional expires at value
        </template>

        <template #form>
            <div class="col-span-6">
                <InputLabel for="message" value="Message" />
                <textarea
                    id="message"
                    v-model="form.message"
                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    rows="5"
                ></textarea>
                <InputError :message="form.errors.message" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <InputLabel for="expires_at" value="Expires At (optional)" />
                <TextInput
                    id="expires_at"
                    v-model="form.expires_at"
                    type="datetime-local"
                    class="mt-1 block w-full"
                />
                <InputError :message="form.errors.expires_at" class="mt-2" />
            </div>
        </template>

        <template #actions>
            <ActionMessage :on="form.recentlySuccessful" class="me-3">
                Saved.
            </ActionMessage>

            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                Save
            </PrimaryButton>
        </template>
    </FormSection>
</template>
