<template>
    <aside class="w-1/4 bg-gray-900 min-h-screen">
        <nav class="p-4">
            <div class="mb-8">
                <div>
                    <Link :href="route(routes.categoryIndex)">
                        <h3 class="text-white mb-2">Категории</h3>
                    </Link>
                </div>
                <div>
                    <template v-for="breadcrumb in breadcrumbs">
                        <Link :href="route(routes.breadcrumb, breadcrumb.id)"
                              class="text-gray-200 block py-4 border-b border-gray-600 text-sm"
                        >< {{ breadcrumb.title }}</Link>
                    </template>
                    <template v-for="categoryChild in categoryChildren">
                        <Link :href="route(routes.breadcrumb, categoryChild.id)"
                              class="text-gray-200 block py-4 border-b border-gray-600 text-sm"
                        >{{ categoryChild.title }}</Link>
                    </template>
                </div>
            </div>
            <ClientProductFilterComponent :routes="routes"
                                          :category="category"
                                          :parameters="parameters"
                                          @set-products="(newProducts) => setProducts(newProducts)"
            ></ClientProductFilterComponent>
        </nav>
    </aside>
    <article class="w-3/4 bg-gray-50 p-4">
        <ClientBreadcrumbIndexComponent :routes="routes"
                                        :breadcrumbs="breadcrumbs"
                                        :entity="category"
        ></ClientBreadcrumbIndexComponent>
        <ClientProductIndexComponent :products="productsData"></ClientProductIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientBreadcrumbIndexComponent from "@/Components/Client/Breadcrumb/Index.vue";
import ClientProductFilterComponent from "@/Components/Client/Product/Filter.vue";
import ClientProductIndexComponent from "@/Components/Client/Product/Index.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientCategoryProductIndex',
    components: {
        ClientBreadcrumbIndexComponent,
        ClientProductFilterComponent,
        ClientProductIndexComponent,
        Link,
    },
    layout: ClientLayout,
    props: {
        breadcrumbs: Array,
        category: Object,
        categoryChildren: Array,
        parameters: Array,
        products: Array,
    },
    data() {
        return {
            routes: {
                categoryIndex: 'client.categories.index',
                breadcrumb: 'client.categories.products.index',
                productIndex: 'client.categories.products.index',
            },
            productsData: this.products,
        }
    },
    methods: {
        setProducts(products) {
            this.productsData = products;
        }
    }
}
</script>

<style scoped>

</style>
