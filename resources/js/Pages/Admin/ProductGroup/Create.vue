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
    name: 'AdminProductGroupCreate',
    layout: AdminLayout,
    components: {
        EntityCreateComponent
    },
    data() {
        return {
            routes: {
                index: 'admin.product-groups.index',
                store: 'admin.product-groups.store',
            },
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    placeholder: 'Заголовок',
                    component: 'InputTextComponent'
                },
            ],
            values: {
                title: null,
            },
        }
    }
}
</script>

<style scoped>

</style>
