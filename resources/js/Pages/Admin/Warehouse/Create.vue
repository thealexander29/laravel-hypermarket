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
    props: {
        warehouses: Array,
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
                    min: -90,
                    max: 90,
                    component: 'InputNumberComponent'
                },
                {
                    name: 'longitude',
                    type: 'number',
                    placeholder: 'Долгота',
                    min: 0,
                    max: 180,
                    component: 'InputNumberComponent'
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
                {
                    name: 'parent_id',
                    type: 'select',
                    placeholder: 'Родительский склад',
                    values: this.warehouses,
                    append: true,
                    component: 'InputSelectComponent'
                },
                {
                    name: 'parent_term',
                    type: 'number',
                    placeholder: 'Срок доставки от родительского склада',
                    component: 'InputTextComponent'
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
                parent_id: null,
                parent_term: null,
            },
        }
    }
}
</script>

<style scoped>

</style>
