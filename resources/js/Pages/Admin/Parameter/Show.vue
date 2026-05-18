<template>
    <EntityShowComponent :entity="parameter"
                         :routes="routes"
                         :rows="rows"
    ></EntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityShowComponent from "@/Components/Entity/Show.vue";

export default {
    name: 'AdminParameterShow',
    layout: AdminLayout,
    components: {
        EntityShowComponent
    },
    props: {
        parameter: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.parameters.index',
            },
            rows: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
                {
                    key: 'filter_type',
                    title: 'Тип фильтра',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
                {
                    key: 'filter_type_title',
                    title: 'Заголовок типа фильтра',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
