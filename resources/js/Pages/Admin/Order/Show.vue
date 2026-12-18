<template>
    <AdminEntityShowComponent :entity="order"
                              :routes="routes"
                              :rows="rows"
                              :title="title"
    ></AdminEntityShowComponent>
    <AdminCartIndexComponent :carts="order.carts"
    ></AdminCartIndexComponent>
    <AdminDeliveryIndexComponent :routes="routes"
                                 :deliveries="order.deliveries"
    ></AdminDeliveryIndexComponent>
    <AdminTransactionIndexComponent :transactions="order.transactions"
    ></AdminTransactionIndexComponent>
    <AdminContactIndexComponent :contacts="order.contacts"
    ></AdminContactIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminCartIndexComponent from "@/Components/Admin/Cart/Index.vue";
import AdminContactIndexComponent from "@/Components/Admin/Contact/Index.vue";
import AdminDeliveryIndexComponent from "@/Components/Admin/Delivery/Index.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";
import AdminTransactionIndexComponent from "@/Components/Admin/Transaction/Index.vue";

export default {
    name: 'AdminOrderShow',
    layout: AdminLayout,
    components: {
        AdminCartIndexComponent,
        AdminContactIndexComponent,
        AdminDeliveryIndexComponent,
        AdminEntityShowComponent,
        AdminTransactionIndexComponent
    },
    props: {
        order: Object,
    },
    data() {
        return {
            title: 'Заказ #' + this.order.id,
            routes: {
                index: 'admin.orders.index',
                deliveries: {
                    send: 'admin.deliveries.send',
                    setReady: 'admin.deliveries.set-ready',
                },
            },
            rows: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'user_id',
                    title: 'ID пользователя',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'date_added',
                    title: 'Дата создания',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'status',
                    title: 'ID статуса заказа',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'status_title',
                    title: 'Статус заказа',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'total_weight',
                    title: 'Вес корзины (в граммах)',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'total_sum',
                    title: 'Стоимость заказа',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'paid_amount',
                    title: 'Оплачено',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'need_to_pay_amount',
                    title: 'К оплате',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'is_reserved',
                    title: 'Зарезервирован',
                    type: 'boolean',
                    component: 'AdminEntityShowBooleanComponent',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
