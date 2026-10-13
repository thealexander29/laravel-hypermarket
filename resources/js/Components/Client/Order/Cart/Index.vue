<template>
    <div class="mb-4 border-b border-gray-500">
        <div class="mb-2">
            Состав заказа:
        </div>
        <div v-for="cart in order.carts" class="mb-2">
            {{ cart.title }} (арт. {{ cart.article }}) {{ cart.quantity }} шт. - {{ cart.total_sum }}
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderCartIndexComponent',
    components: {
        Link,
    },
    props: {
        routes: Object,
        order: Object,
    }
}
</script>

<style scoped>

</style>
