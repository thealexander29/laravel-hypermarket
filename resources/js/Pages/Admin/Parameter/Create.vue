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
    name: 'AdminParameterCreate',
    layout: AdminLayout,
    components: {
        AdminEntityCreateComponent
    },
    props: {
        filterTypes: Array,
    },
    data() {
        return {
            title: 'Добавить параметр',
            routes: {
                index: 'admin.parameters.index',
                store: 'admin.parameters.store',
            },
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    placeholder: 'Заголовок',
                    component: 'InputTextComponent'
                },
                {
                    name: 'label',
                    type: 'text',
                    placeholder: 'Код',
                    component: 'InputTextComponent'
                },
                {
                    name: 'filter_type',
                    type: 'select',
                    placeholder: 'Тип фильтра',
                    values: this.filterTypes,
                    component: 'InputSelectComponent'
                },
                {
                    name: 'is_show_card',
                    type: 'checkbox',
                    placeholder: 'Показывать в карточке продукта',
                    component: 'InputCheckboxComponent'
                },
            ],
            values: {
                title: null,
                label: null,
                filter_type: null,
                is_show_card: null,
            },
        }
    }
}
</script>

<style scoped>

</style>
