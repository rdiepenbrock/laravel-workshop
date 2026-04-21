<script setup>
import RepostIcon from "./Icons/RepostIcon.vue";
import {Form} from "@inertiajs/vue3";

defineProps({post: Object});
</script>

<template>
    <Form :action="route('posts.repost', [post.profile, post])" method="POST">
        <div class="flex items-center gap-1">
            <button :class="post.has_reposted ? 'hover:text-pixl text-pixl' : ''"
                    aria-label="Repost"
            >
                <RepostIcon/>
            </button>
            <span :class="post.has_reposted ? 'hover:text-pixl text-pixl' : ''"
                  class="text-sm">{{ post.reposts_count }}</span>
        </div>
    </Form>
</template>
