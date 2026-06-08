<template>
    <AdminEntityCreateComponent :routes="routes"
                           :fields="fields"
                           :values="values"
    ></AdminEntityCreateComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityCreateComponent from "@/Components/Admin/Entity/Create.vue";

export default {
    name: 'AdminProductGroupCreate',
    layout: AdminLayout,
    components: {
        AdminEntityCreateComponent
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
