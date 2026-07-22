<template>
    <div class="mb-8">
        <div>
            <Link :href="route(routes.categories.index)">
                <h3 class="text-white mb-2">Категории</h3>
            </Link>
        </div>
        <div>
            <template v-for="breadcrumb in breadcrumbs">
                <Link :href="route(routes.categories.show, breadcrumb.id)"
                      class="text-gray-200 block py-4 border-b border-gray-600 text-sm"
                >< {{ breadcrumb.title }}</Link>
            </template>
            <template v-for="child in children">
                <Link :href="route(routes.categories.show, child.id)"
                      class="text-gray-200 block py-4 border-b border-gray-600 text-sm"
                >{{ child.title }}</Link>
            </template>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientMenuLeftComponent',
    components: {
        Link,
    },
    props: {
        routes: Object,
        breadcrumbs: Array,
        children: Array,
    }
}
</script>

<style scoped>

</style>
