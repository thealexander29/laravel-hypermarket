<template>
    <AdminEntityCreateComponent :routes="routes"
                                :fields="fields"
                                :values="values"
                                :title="title"
    ></AdminEntityCreateComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityCreateComponent from "@/Components/Admin/Entity/Create.vue";

export default {
    name: 'AdminWarehouseCreate',
    layout: AdminLayout,
    components: {
        AdminEntityCreateComponent
    },
    data() {
        return {
            title: 'Добавить склад',
            routes: {
                index: 'admin.warehouses.index',
                store: 'admin.warehouses.store',
            },
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    placeholder: 'Заголовок',
                    component: 'InputTextComponent'
                },
                {
                    name: 'uuid',
                    type: 'text',
                    placeholder: 'Код',
                    component: 'InputTextComponent'
                },
                {
                    name: 'region',
                    type: 'text',
                    placeholder: 'Регион',
                    component: 'InputTextComponent'
                },
                {
                    name: 'city',
                    type: 'text',
                    placeholder: 'Город',
                    component: 'InputTextComponent'
                },
                {
                    name: 'address',
                    type: 'text',
                    placeholder: 'Адрес',
                    component: 'InputTextComponent'
                },
                {
                    name: 'latitude',
                    type: 'number',
                    placeholder: 'Широта',
                    component: 'InputTextComponent'
                },
                {
                    name: 'longitude',
                    type: 'number',
                    placeholder: 'Долгота',
                    component: 'InputTextComponent'
                },
                {
                    name: 'phone',
                    type: 'text',
                    placeholder: 'Контактный телефон',
                    component: 'InputTextComponent'
                },
                {
                    name: 'comment',
                    type: 'text',
                    placeholder: 'Комментарий',
                    component: 'InputTextareaComponent'
                },
            ],
            values: {
                title: null,
                uuid: null,
                region: null,
                city: null,
                address: null,
                latitude: null,
                longitude: null,
                phone: null,
                comment: null,
            },
        }
    }
}
</script>

<style scoped>

</style>
