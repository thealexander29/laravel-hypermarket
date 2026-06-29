<template>
    <aside class="w-1/4 bg-gray-900 min-h-screen">
        <nav>
        </nav>
    </aside>
    <article class="w-3/4 bg-gray-50 p-4">
        <div class="mb-4">
            <template v-for="breadcrumb in breadcrumbs">
                <Link :href="route(routes.productIndex, breadcrumb.id)">{{ breadcrumb.title }}</Link>
                <span> / </span>
            </template>
            <span>{{ category.title }}</span>
        </div>
        <ClientProductIndexComponent :products="products"></ClientProductIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientProductIndexComponent from "@/Components/Client/Product/Index.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientCategoryProductIndex',
    components: {
        ClientProductIndexComponent,
        Link,
    },
    layout: ClientLayout,
    props: {
        breadcrumbs: Array,
        category: Object,
        parameters: Array,
        products: Array,
    },
    data() {
        return {
            routes: {
                productIndex: 'client.categories.products.index',
            }
        }
    }
}
</script>

<style scoped>

</style>
