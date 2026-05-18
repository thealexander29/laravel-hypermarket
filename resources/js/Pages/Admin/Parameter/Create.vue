<template>
    <EntityCreateComponent :routes="routes"
                           :fields="fields"
                           :values="values"
    ></EntityCreateComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityCreateComponent from "@/Components/Entity/Create.vue";

export default {
    name: 'AdminParameterCreate',
    layout: AdminLayout,
    components: {
        EntityCreateComponent
    },
    props: {
        filterTypes: Array,
    },
    data() {
        return {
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
                    name: 'filter_type',
                    type: 'select',
                    placeholder: 'Тип фильтра',
                    values: this.filterTypes,
                    component: 'InputSelectComponent'
                },
            ],
            values: {
                title: null,
                filter_type: null,
            },
        }
    }
}
</script>

<style scoped>

</style>
