<template>
    <AdminEntityShowComponent :entity="warehouse"
                              :routes="routes"
                              :rows="rows"
                              :title="title"
    ></AdminEntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminWarehouseShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent
    },
    props: {
        warehouse: Object,
    },
    data() {
        return {
            title: this.warehouse.title,
            routes: {
                destroy: 'admin.warehouses.destroy',
                edit: 'admin.warehouses.edit',
                index: 'admin.warehouses.index',
            },
            rows: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'region',
                    title: 'Регион',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'city',
                    title: 'Город',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'address',
                    title: 'Адрес',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'latitude',
                    title: 'Широта',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'longitude',
                    title: 'Долгота',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'phone',
                    title: 'Контактный телефон',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'comment',
                    title: 'Комментарий',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'parent_id',
                    title: 'Родительский склад',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'parent_term',
                    title: 'Срок доставки от родительского склада',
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
