<template>
    <div>
        <div class="mb-4 border-b border-gray-500">
            <div class="mb-2 text-lg">
                <strong>Заказ #{{ order.id }}</strong>
            </div>
            <div class="mb-2">
                Дата создания заказа: {{ order.date_added }}
            </div>
            <div class="mb-2">
                Статус заказа: {{ order.status_title }}
            </div>
            <div class="mb-2">
                Вес корзины: {{ order.total_weight }} г.
            </div>
            <div class="mb-2">
                Стоимость заказа: <strong>{{ order.total_sum }}</strong>
            </div>
        </div>
        <ClientOrderCartIndexComponent :order="order"></ClientOrderCartIndexComponent>
        <template v-if="order.deliveries.length > 0">
            <ClientOrderDeliveryIndexComponent :order="order"
            ></ClientOrderDeliveryIndexComponent>
        </template>
        <template v-if="order.transactions.length > 0">
            <ClientOrderTransactionIndexComponent :routes="routes"
                                                  :order="order"
            ></ClientOrderTransactionIndexComponent>
        </template>
        <template v-if="order.contacts.length > 0">
            <ClientOrderContactIndexComponent :order="order"
            ></ClientOrderContactIndexComponent>
        </template>
        <div class="flex justify-between">
            <ClientOrderShowBackComponent :routes="routes"></ClientOrderShowBackComponent>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import ClientOrderCartIndexComponent from "@/Components/Client/Order/Cart/Index.vue";
import ClientOrderContactIndexComponent from "@/Components/Client/Order/Contact/Index.vue";
import ClientOrderDeliveryIndexComponent from "@/Components/Client/Order/Delivery/Index.vue";
import ClientOrderShowBackComponent from "@/Components/Client/Order/Show/Back.vue";
import ClientOrderTransactionIndexComponent from "@/Components/Client/Order/Transaction/Index.vue";

export default {
    name: 'ClientOrderShowComponent',
    components: {
        ClientOrderCartIndexComponent,
        ClientOrderContactIndexComponent,
        ClientOrderDeliveryIndexComponent,
        ClientOrderShowBackComponent,
        ClientOrderTransactionIndexComponent,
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
                        update: 'client.orders.transactions.update',
                    },
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
