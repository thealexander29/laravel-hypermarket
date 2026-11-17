<template>
    <AdminEntityEditComponent :entity="warehouse"
                              :routes="routes"
                              :fields="fields"
                              :values="values"
                              :title="title"
    ></AdminEntityEditComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityEditComponent from "@/Components/Admin/Entity/Edit.vue";

export default {
    name: 'AdminWarehouseEdit',
    layout: AdminLayout,
    components: {
        AdminEntityEditComponent
    },
    props: {
        warehouses: Array,
        warehouse: Object,
    },
    data() {
        return {
            title: 'Редактировать склад',
            routes: {
                index: 'admin.warehouses.index',
                update: 'admin.warehouses.update',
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
                title: this.warehouse.title,
                uuid: this.warehouse.uuid,
                region: this.warehouse.region,
                city: this.warehouse.city,
                address: this.warehouse.address,
                latitude: this.warehouse.latitude,
                longitude: this.warehouse.longitude,
                phone: this.warehouse.phone,
                comment: this.warehouse.comment,
                parent_id: this.warehouse.parent_id,
                parent_term: this.warehouse.parent_term,
            },
        }
    }
}
</script>

<style scoped>

</style>
