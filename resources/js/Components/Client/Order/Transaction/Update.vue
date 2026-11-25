<template>
    <Link :href="route(routes.orders.transactions.update, [order.id, transaction.id])"
          method="post"
          class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Оплатить</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderTransactionUpdateComponent',
    components: {
        Link,
    },
    props: {
        routes: Object,
        order: Object,
        transaction: Object,
    }
}
</script>

<style scoped>

</style>
