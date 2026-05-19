<template>
    <EntityIndexComponent :entities="productGroups"
                          :routes="routes"
                          :columns="columns"
    ></EntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityIndexComponent from "@/Components/Entity/Index.vue";

export default {
    name: 'AdminProductGroupIndex',
    layout: AdminLayout,
    components: {
        EntityIndexComponent
    },
    props: {
        productGroups: Array,
    },
    data() {
        return {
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
                    component: 'EntityIndexTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'show',
                    component: 'EntityIndexShowComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
