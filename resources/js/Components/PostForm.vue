<script setup>
import UploadImageIcon from "./Icons/UploadImageIcon.vue";
import UploadVideoIcon from "./Icons/UploadVideoIcon.vue";
import {Form} from '@inertiajs/vue3';

defineProps({profile: Object});
</script>

<template>
    <div class="border-pixl-light/10 mt-8 flex items-start gap-4 border-b pb-4">
        <a :href="route('profiles.show', profile)" class="shrink-0">
            <img
                :alt="`Avatar for ${profile.display_name}`"
                :src="profile.avatar_url"
                class="size-10 object-cover"
            />
        </a>
        <Form #default="{ errors }"
              :action="route('posts.store')"
              class="grow"
              method="POST"
              resetOnSuccess
        >
            <label class="sr-only" for="content">Post Body</label>
            <textarea
                id="content"
                :placeholder="`What's up ${profile.handle}?`"
                class="w-full resize-none text-lg"
                name="content"
            ></textarea>
            <div v-if="errors.content" class="mt-2 mb-2 text-sm text-red-500" v-text="errors.content"/>
            <div class="flex items-center justify-between gap-4">
                <div class="flex gap-4">
                    <button type="button">
                        <UploadImageIcon/>
                    </button>
                    <button type="button">
                        <UploadVideoIcon/>
                    </button>
                </div>
                <button
                    class="bg-pixl hover:bg-pixl/90 active:bg-pixl/95 text-pixl-dark border border-transparent px-4 py-1 text-sm"
                    type="submit"
                >
                    Post
                </button>
            </div>
        </Form>
    </div>
</template>
