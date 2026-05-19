<template>
    <EntityShowComponent :entity="productGroup"
                         :routes="routes"
                         :rows="rows"
    ></EntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityShowComponent from "@/Components/Entity/Show.vue";

export default {
    name: 'AdminProductGroupShow',
    layout: AdminLayout,
    components: {
        EntityShowComponent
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
                    component: 'EntityShowTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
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
