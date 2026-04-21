<script setup>
import ReplyIcon from "./Icons/ReplyIcon.vue";

defineProps({
    active: {type: Boolean, default: false},
    count: {type: Number, default: 0},
});
</script>

<template>
    <div class="flex items-center gap-1">
        <button aria-label="Reply" class="hover:text-pixl">
            <ReplyIcon />
        </button>
        <span :class="active ? 'hover:text-pixl text-pixl' : ''"
              class="text-sm">{{ count }}</span>
    </div>
</template>
