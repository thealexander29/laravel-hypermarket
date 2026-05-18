<template>
    <EntityEditComponent :entity="parameter"
                         :routes="routes"
                         :fields="fields"
                         :values="values"
    ></EntityEditComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityEditComponent from "@/Components/Entity/Edit.vue";

export default {
    name: 'AdminParameterEdit',
    layout: AdminLayout,
    components: {
        EntityEditComponent
    },
    props: {
        parameter: Object,
        filterTypes: Array,
    },
    data() {
        return {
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
                    name: 'filter_type',
                    type: 'select',
                    placeholder: 'Тип фильтра',
                    values: this.filterTypes,
                    component: 'InputSelectComponent'
                },
            ],
            values: {
                title: this.parameter.title,
                filter_type: this.parameter.filter_type,
            },
        }
    }
}
</script>

<style scoped>

</style>
