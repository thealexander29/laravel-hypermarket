<template>
    <div v-if="groupedParameterProducts.length > 0" class="mb-4">
        <div v-for="groupedParameterProduct in groupedParameterProducts"
             class="mb-2 pb-4 border-b border-gray-200"
        >
            <div class="mb-4">
                <h3 class="text-lg">{{ groupedParameterProduct.title }}</h3>
            </div>
            <div>
                <Link v-for="parameterProduct in groupedParameterProduct.parameter_products"
                      :href="route(routes.products.show, parameterProduct.product_id)"
                      :class="[
                          parameterProduct.product_id === product.id
                            ? 'text-white bg-sky-600'
                            : 'text-sky-600',
                          'inline-block mb-2 mr-2 p-2 border border-sky-600 border-rounded'
                      ]"
                >{{ parameterProduct.value }}</Link>
            </div>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientProductParameterProductsComponent',
    components: {
        Link,
    },
    props: {
        routes: Object,
        product: Object,
        groupedParameterProducts: Array,
    }
}
</script>

<style scoped>

</style>
