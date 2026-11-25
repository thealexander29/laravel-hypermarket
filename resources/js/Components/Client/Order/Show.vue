<template>
    <div>
        <div class="mb-4 border-b border-gray-500">
            <div class="mb-2 text-lg">
                Заказ #{{ order.id }}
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
                Стоимость заказа: {{ order.total_sum }}
            </div>
        </div>
        <ClientOrderCartIndexComponent :order="order"></ClientOrderCartIndexComponent>
        <template v-if="order.transactions.length > 0">
            <ClientOrderTransactionIndexComponent :routes="routes"
                                                  :order="order"
            ></ClientOrderTransactionIndexComponent>
        </template>
        <div class="text-right mb-4" v-if="order.need_to_pay_amount > 0">
            Итого к оплате: {{ order.need_to_pay_amount }}
        </div>
        <div class="flex justify-between">
            <ClientOrderShowBackComponent :routes="routes"></ClientOrderShowBackComponent>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import ClientOrderCartIndexComponent from "@/Components/Client/Order/Cart/Index.vue";
import ClientOrderShowBackComponent from "@/Components/Client/Order/Show/Back.vue";
import ClientOrderTransactionIndexComponent from "@/Components/Client/Order/Transaction/Index.vue";

export default {
    name: 'ClientOrderShowComponent',
    components: {
        ClientOrderCartIndexComponent,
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
