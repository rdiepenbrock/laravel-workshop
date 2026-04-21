<script setup>
import Layout from '../../Layouts/Layout.vue';
import PostForm from '../../Components/PostForm.vue';
import Post from "../../Components/Post.vue";
import Footer from "../../Components/Footer.vue";
import {Link} from "@inertiajs/vue3";

defineProps({
    profile: Object,
    posts: Array,
});
</script>

<template>
    <Layout>

        <main class="-mx-4 flex grow flex-col gap-4 overflow-y-auto px-4 py-4">
            <div class="h-full">
                <nav class="overflow-x-auto [scrollbar-width:none]">
                    <ul class="flex min-w-max justify-end gap-8 text-sm">
                        <li class="flex items-center">
                            <a href="#">For you</a>
                        </li>
                        <li class="flex items-center">
                            <a class="text-pixl-light/60 hover:text-pixl-light/80" href="#">Idea streams</a>
                        </li>
                        <li class="flex items-center">
                            <a class="text-pixl-light/60 hover:text-pixl-light/80" href="#">Following</a>
                        </li>
                        <li class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border-pixl/50 hover:border-pixl/60 active:border-pixl/75 text-pixl border px-2 py-1 text-sm">
                            <Link v-if="profile.id === $page.props.auth.user?.profile.id"
                                  :href="route('logout')"
                            >
                                Sign Out
                            </Link>
                        </li>
                    </ul>
                </nav>
            </div>

            <PostForm :profile="profile"/>

            <ol class="mt-4">
                <Post v-for="post in posts" :key="post.id" :post="post"/>
            </ol>

            <Footer/>
        </main>

    </Layout>
</template>
