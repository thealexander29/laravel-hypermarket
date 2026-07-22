<template>
    <div v-if="product.group_products.length > 0"
         class="p-4 bg-white border border-gray-200"
    >
        <div class="mb-4">
            <h3 class="text-lg">Другие варианты</h3>
        </div>
        <div class="grid grid-cols-4 gap-4">
            <Link v-for="groupProduct in product.group_products"
                  :href="route(routes.products.show, groupProduct.id)"
            >
                <img :src="groupProduct.preview_image_url" :alt="groupProduct.title">
                <div class="text-sm text-center">
                    <div :class="groupProduct.old_price ? 'text-red-600' : ''"
                    >{{ groupProduct.price }}</div>
                    <div v-if="groupProduct.old_price"
                         class="line-through"
                    >{{ groupProduct.old_price }}</div>
                </div>
            </Link>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientProductGroupProductsComponent',
    components: {
        Link,
    },
    props: {
        routes: Object,
        product: Object,
    }
}
</script>

<style scoped>

</style>
