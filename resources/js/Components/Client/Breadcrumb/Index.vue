<template>
    <div class="mb-4">
        <template v-for="breadcrumb in breadcrumbs">
            <Link :href="route(routes.productIndex, breadcrumb.id)">{{ breadcrumb.title }}</Link>
            <span> / </span>
        </template>
        <span>{{ category.title }}</span>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientBreadcrumbIndexComponent',
    components: {
        Link,
    },
    props: {
        breadcrumbs: Array,
        category: Object,
        routes: Object,
    }
}
</script>

<style scoped>

</style>
