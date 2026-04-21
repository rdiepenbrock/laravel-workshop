<script setup>
import {Form} from "@inertiajs/vue3";
import UploadVideoIcon from "./Icons/UploadVideoIcon.vue";
import UploadImageIcon from "./Icons/UploadImageIcon.vue";

defineProps({
    profile: Object,
    post: Object
});

let emit = defineEmits(['success']);
</script>

<template>
    <div class="border-pixl-light/10 bg-pixl-light/[3%] mt-8 flex items-start gap-4 border-t p-4">
        <a :href="route('profiles.show', profile)" class="shrink-0">
            <img :alt="`Avatar for ${profile.display_name}`"
                 :src="profile.avatar_url"
                 class="size-10 object-cover"
            />
        </a>
        <Form #default="{ errors }"
              :action="route('posts.reply', [post.profile, post])"
              class="grow"
              method="POST"
              resetOnSuccess
              @success="emit('success')"
        >
            <label class="sr-only" for="content">Reply Body</label>
            <textarea
                id="content"
                :placeholder="`Reply to ${post.profile.display_name}'s post`"
                class="w-full resize-none text-lg"
                name="content"
                rows="5"></textarea>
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
