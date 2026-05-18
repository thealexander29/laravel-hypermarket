<template>
    <EntityIndexComponent :entities="parameters"
                          :routes="routes"
                          :columns="columns"
    ></EntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityIndexComponent from "@/Components/Entity/Index.vue";

export default {
    name: 'AdminParameterIndex',
    layout: AdminLayout,
    components: {
        EntityIndexComponent
    },
    props: {
        parameters: Array,
    },
    data() {
        return {
            routes: {
                create: 'admin.parameters.create',
                destroy: 'admin.parameters.destroy',
                edit: 'admin.parameters.edit',
                show: 'admin.parameters.show',
            },
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'EntityIndexTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'show',
                    component: 'EntityIndexShowComponent',
                },
                {
                    key: 'filter_type',
                    title: 'Тип фильтра',
                    type: 'text',
                    component: 'EntityIndexTextComponent',
                },
                {
                    key: 'filter_type_title',
                    title: 'Заголовок типа фильтра',
                    type: 'text',
                    component: 'EntityIndexTextComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
