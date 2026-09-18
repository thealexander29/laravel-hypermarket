<template>
    <Link :href="route(routes.orders.transactions.store, order.id)"
          method="post"
          class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Оплатить</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderTransactionCreateComponent',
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
