<template>
    <div class="w-3/4 mx-auto">
        <div class="grid grid-cols-3 gap-4">
            <template v-for="category in categories">
                <Link :href="route(routes.categories.show, category.id)">{{ category.title }}</Link>
            </template>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientCategoryIndexComponent',
    components: {
        Link
    },
    props: {
        routes: Object,
        categories: Array,
    }
}
</script>

<style scoped>

</style>
