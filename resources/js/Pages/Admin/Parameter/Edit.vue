<template>
    <AdminEntityEditComponent :entity="parameter"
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
    name: 'AdminParameterEdit',
    layout: AdminLayout,
    components: {
        AdminEntityEditComponent
    },
    props: {
        parameter: Object,
        filterTypes: Array,
    },
    data() {
        return {
            title: 'Редактировать параметр',
            routes: {
                index: 'admin.parameters.index',
                update: 'admin.parameters.update',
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
                title: this.parameter.title,
                label: this.parameter.label,
                filter_type: this.parameter.filter_type,
                is_show_card: this.parameter.is_show_card,
            },
        }
    }
}
</script>

<style scoped>

</style>
