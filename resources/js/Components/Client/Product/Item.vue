<template>
    <div class="p-4 border border-gray-200 bg-white">
        <Link :href="route(routes.products.show, product.id)">
            <h3>{{ product.title }}</h3>
            <img :src="product.preview_image_url" :alt="product.title">
        </Link>
        <div class="flex items-center justify-between">
            <p>{{ product.price }}</p>
            <p>{{ product.old_price }}</p>
        </div>
        <ClientCartStoreOrUpdateComponent :routes="routes"
                                          :product="product"
        ></ClientCartStoreOrUpdateComponent>
    </div>
</template>

<script>
import ClientCartStoreOrUpdateComponent from "@/Components/Client/Cart/StoreOrUpdate.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientProductItemComponent',
    components: {
        ClientCartStoreOrUpdateComponent,
        Link
    },
    props: {
        product: Object,
        routes: Object,
    }
}
</script>

<style scoped>

</style>
