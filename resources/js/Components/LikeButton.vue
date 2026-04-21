<script setup>
import HeartIcon from "./Icons/HeartIcon.vue";
import {Form} from "@inertiajs/vue3";

defineProps({post: Object});
</script>

<template>
    <Form :action="route(post.has_liked ? 'posts.unlike' : 'posts.like', [post.profile, post])" method="POST">
        <div class="flex items-center gap-1">
            <button :class="post.has_liked ? 'hover:text-pixl text-pixl' : ''" aria-label="Like"
                    data-test="like-post-button">
                <HeartIcon/>
            </button>
            <span :class="post.has_liked ? 'hover:text-pixl text-pixl' : ''"
                  class="text-sm" data-test="like-post-count">{{ post.likes_count }}</span>
        </div>
    </Form>
</template>
