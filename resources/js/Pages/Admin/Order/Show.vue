<template>
    <AdminEntityShowComponent :entity="order"
                              :routes="routes"
                              :rows="rows"
                              :title="title"
    ></AdminEntityShowComponent>
    <AdminCartIndexComponent :carts="order.carts"
    ></AdminCartIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminCartIndexComponent from "@/Components/Admin/Cart/Index.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminOrderShow',
    layout: AdminLayout,
    components: {
        AdminCartIndexComponent,
        AdminEntityShowComponent
    },
    props: {
        order: Object,
    },
    data() {
        return {
            title: 'Заказ #' + this.order.id,
            routes: {
                index: 'admin.orders.index',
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
                    key: 'total_sum',
                    title: 'Сумма',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
