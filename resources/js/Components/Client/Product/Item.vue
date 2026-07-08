<template>
    <div class="p-4 border border-gray-200 bg-white">
        <Link :href="route(routes.show, product.id)">
            <h3>{{ product.title }}</h3>
            <img :src="product.preview_image_url" :alt="product.title">
        </Link>
        <div class="flex items-center justify-between">
            <p>{{ product.price }}</p>
            <p>{{ product.old_price }}</p>
        </div>
        <div>
            <a href="#" class="block p-4 bg-indigo-600 text-white text-center">Купить</a>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientProductItemComponent',
    components: {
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
