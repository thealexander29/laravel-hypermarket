<template>
    <div class="mb-4">
        <Link :href="route(routes.categories.index)">Категории</Link>
        <span> / </span>
        <template v-for="breadcrumb in breadcrumbs">
            <Link :href="route(routes.categories.show, breadcrumb.id)">{{ breadcrumb.title }}</Link>
            <span> / </span>
        </template>
        <span>{{ entity.title }}</span>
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
        entity: Object,
        routes: Object,
    }
}
</script>

<style scoped>

</style>
