<template>
    <div class="w-3/4 mx-auto">
        <div class="mb-4">
            <div v-for="cart in order.carts" class="mb-2">
                {{ cart.product_title }} x{{ cart.quantity }} - {{ cart.total_sum }}
            </div>
        </div>
        <div class="text-right">
            <div class="mb-4">
                Итого: {{ order.total_sum }}
            </div>
            <div>
                <Link :href="route(routes.orders.transactions.store, order.id)"
                      method="post"
                      class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
                >Оплатить</Link>
            </div>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderCreateTransactionComponent',
    components: {
        Link,
    },
    props: {
        order: Object,
    },
    data() {
        return {
            routes: {
                orders: {
                    transactions: {
                        store: 'client.orders.transactions.store',
                    },
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
