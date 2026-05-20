<template>
    <EntityShowComponent :entity="product"
                         :routes="routes"
                         :rows="rows"
    ></EntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityShowComponent from "@/Components/Entity/Show.vue";

export default {
    name: 'AdminProductShow',
    layout: AdminLayout,
    components: {
        EntityShowComponent
    },
    props: {
        product: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.products.index',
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
                    key: 'price',
                    title: 'Цена',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
                {
                    key: 'quantity',
                    title: 'Количество на складе',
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
