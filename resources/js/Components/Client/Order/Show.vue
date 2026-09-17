<template>
    <div class="w-3/4 mx-auto">
        <div class="mb-4 border-b border-gray-500">
            <div class="mb-2">
                Заказ #{{ order.id }}
            </div>
            <div class="mb-2">
                Дата создания заказа: {{ order.date_added }}
            </div>
            <div class="mb-4">
                Статус заказа: {{ order.status_title }}
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-2">
                Состав заказа:
            </div>
            <div v-for="cart in order.carts" class="mb-2">
                {{ cart.product_title }} ({{ cart.quantity }} шт.) - {{ cart.total_sum }}
            </div>
        </div>
        <div class="text-right mb-4">
            Итого: {{ order.total_sum }}
        </div>
        <div class="flex justify-between">
            <Link :href="route(routes.orders.index)"
                  class="inline-block py-2 px-3 bg-gray-500 border border-gray-900 text-center text-white"
            >Вернуться к списку заказов</Link>
            <Link :href="route(routes.orders.transactions.store, order.id)"
                  method="post"
                  class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
            >Оплатить</Link>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderShowComponent',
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
                    index: 'client.orders.index',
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
