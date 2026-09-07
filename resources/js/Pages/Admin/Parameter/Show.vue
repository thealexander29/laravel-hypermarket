<template>
    <AdminEntityShowComponent :entity="parameter"
                              :routes="routes"
                              :rows="rows"
                              :title="title"
    ></AdminEntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminParameterShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent
    },
    props: {
        parameter: Object,
    },
    data() {
        return {
            title: this.parameter.title,
            routes: {
                destroy: 'admin.parameters.destroy',
                edit: 'admin.parameters.edit',
                index: 'admin.parameters.index',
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
                    key: 'label',
                    title: 'Код',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'filter_type',
                    title: 'Тип фильтра',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'filter_type_title',
                    title: 'Заголовок типа фильтра',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'is_show_card',
                    title: 'Показывать в карточке продукта',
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
