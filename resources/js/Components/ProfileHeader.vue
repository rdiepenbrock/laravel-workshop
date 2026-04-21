<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({profile: Object});
</script>

<template>
    <header>
        <img :alt="`Cover for ${profile.display_name}`"
             :src="profile.cover_url"
        />
        <div class="-mt-10 flex flex-wrap items-end justify-between gap-4 md:-mt-16">
            <div class="flex items-end gap-4">
                <img :alt="`Avatar for ${profile.display_name}`"
                     :src="profile.avatar_url"
                     class="size-20 object-cover md:size-32"
                />
                <div class="flex flex-col text-sm md:gap-1">
                    <p class="text-lg md:text-xl">{{ profile.display_name }}</p>
                    <p class="text-pixl-light/60 text-sm">@{{ profile.handle }}</p>
                </div>
            </div>
            <Link v-if="profile.id !== $page.props.auth.user?.profile.id"
                  :href="route(profile.has_followed ? 'profiles.unfollow' : 'profiles.follow', profile)"
                  class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border-pixl/50 hover:border-pixl/60 active:border-pixl/75 text-pixl border px-2 py-1 text-sm"
                  data-test="follow-button" method="post"
            >
                {{ profile.has_followed ? 'Unfollow' : 'Follow' }}
            </Link>
            <Link v-if="profile.id === $page.props.auth.user?.profile.id"
                  :href="route('logout')"
                  class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border-pixl/50 hover:border-pixl/60 active:border-pixl/75 text-pixl border px-2 py-1 text-sm"
            >
                Sign Out
            </Link>
        </div>
        <div class="[&_a]:text-pixl mt-8 [&_a]:hover:underline">
            <p>{{ profile.bio }}</p>
        </div>
        <dl class="mt-6 flex gap-6">
            <div class="flex gap-1.5">
                <dd>{{ profile.followings_count }}</dd>
                <dt class="text-pixl-light/60">Following</dt>
            </div>
            <div class="flex gap-1.5">
                <dd>{{ profile.followers_count }}</dd>
                <dt class="text-pixl-light/60">Followers</dt>
            </div>
        </dl>
    </header>

    <div class="mt-6 h-full">
        <nav class="overflow-x-auto [scrollbar-width:none]">
            <ul class="flex min-w-max justify-end gap-8 text-sm">
                <li>
                    <Link :class="route().current('profiles.show') ? 'text-pixl' : 'text-pixl-light/60'"
                          :href="route('profiles.show', profile)"
                          class=" hover:text-pixl-light/80"
                    >
                        Posts
                    </Link>
                </li>
                <li>
                    <Link :class="route().current('profiles.replies') ? 'text-pixl' : 'text-pixl-light/60'"
                          :href="route('profiles.replies', profile)"
                          class=" hover:text-pixl-light/80"
                    >
                        Replies
                    </Link>
                </li>
                <li>
                    <Link :class="route().current('profiles.highlights') ? 'text-pixl' : 'text-pixl-light/60'"
                          class=" hover:text-pixl-light/80"
                          href=""
                    >
                        Highlights
                    </Link>
                </li>
                <li>
                    <Link :class="route().current('profiles.streams') ? 'text-pixl' : 'text-pixl-light/60'"
                          class=" hover:text-pixl-light/80"
                          href=""
                    >
                        Inspiration Streams
                    </Link>
                </li>
            </ul>
        </nav>
    </div>
</template>
