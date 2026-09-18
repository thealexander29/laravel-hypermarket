<template>
    <AdminEntityIndexComponent :entities="orders"
                               :routes="routes"
                               :columns="columns"
                               :title="title"
    ></AdminEntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminOrderIndex',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent
    },
    props: {
        orders: Array,
    },
    data() {
        return {
            title: 'Заказы',
            routes: {
                show: 'admin.orders.show',
            },
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'show',
                    component: 'AdminEntityIndexShowComponent',
                },
                {
                    key: 'user_id',
                    title: 'ID пользователя',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'date_added',
                    title: 'Дата создания',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'status_title',
                    title: 'Статус заказа',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'total_sum',
                    title: 'Стоимость заказа',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'paid_amount',
                    title: 'Оплачено',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'need_to_pay_amount',
                    title: 'К оплате',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
