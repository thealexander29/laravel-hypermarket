<template>
    <AdminEntityEditComponent :entity="productGroup"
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
    name: 'AdminProductGroupEdit',
    layout: AdminLayout,
    components: {
        AdminEntityEditComponent
    },
    props: {
        productGroup: Object,
    },
    data() {
        return {
            title: 'Редактировать группу продуктов',
            routes: {
                index: 'admin.product-groups.index',
                update: 'admin.product-groups.update',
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
                title: this.productGroup.title,
            },
        }
    }
}
</script>

<style scoped>

</style>
