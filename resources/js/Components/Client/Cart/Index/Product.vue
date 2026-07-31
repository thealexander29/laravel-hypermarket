<template>
    <Link :href="route(routes.products.show, product.id)">{{ product.title }}</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientCartIndexProductComponent',
    components: {
        Link
    },
    props: {
        routes: Object,
        cart: Object,
        product: Object,
    },
    emits: [
        'change-cart',
    ]
}
</script>

<style scoped>

</style>
