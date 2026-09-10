<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <div v-if="errors.length > 0" class="mb-4">
                <ErrorIndexComponent :errors="errors"></ErrorIndexComponent>
            </div>
            <div v-if="backUrl">
                <Link :href="backUrl">{{ backText }}</Link>
            </div>
        </div>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ErrorIndexComponent from "@/Components/Error/Index.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientErrorIndex',
    components: {
        Link,
        ErrorIndexComponent,
    },
    layout: ClientLayout,
    props: {
        errors: Array,
        backUrl: String,
        backText: String,
    }
}
</script>

<style scoped>

</style>
