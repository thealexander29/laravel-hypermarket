<template>
    <AdminEntityIndexComponent :entities="warehouses"
                               :routes="routes"
                               :columns="columns"
                               :title="title"
    ></AdminEntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminWarehouseIndex',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent
    },
    props: {
        warehouses: Array,
    },
    data() {
        return {
            title: 'Склады',
            routes: {
                create: 'admin.warehouses.create',
                destroy: 'admin.warehouses.destroy',
                edit: 'admin.warehouses.edit',
                show: 'admin.warehouses.show',
            },
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'show',
                    component: 'AdminEntityIndexShowComponent',
                },
                {
                    key: 'region',
                    title: 'Регион',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'city',
                    title: 'Город',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'address',
                    title: 'Адрес',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'parent_id',
                    title: 'Родительский склад',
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
