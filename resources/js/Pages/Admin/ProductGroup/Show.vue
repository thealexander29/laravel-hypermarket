<template>
    <AdminEntityShowComponent :entity="productGroup"
                         :routes="routes"
                         :rows="rows"
    ></AdminEntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminProductGroupShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent
    },
    props: {
        productGroup: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.product-groups.index',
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
            ],
        }
    },
}
</script>

<style scoped>

</style>
