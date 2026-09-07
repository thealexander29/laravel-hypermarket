<template>
    <AdminEntityIndexComponent :entities="productGroups"
                               :routes="routes"
                               :columns="columns"
                               :title="title"
    ></AdminEntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminProductGroupIndex',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent
    },
    props: {
        productGroups: Array,
    },
    data() {
        return {
            title: 'Группы продуктов',
            routes: {
                create: 'admin.product-groups.create',
                destroy: 'admin.product-groups.destroy',
                edit: 'admin.product-groups.edit',
                show: 'admin.product-groups.show',
            },
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'show',
                    component: 'AdminEntityIndexShowComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
