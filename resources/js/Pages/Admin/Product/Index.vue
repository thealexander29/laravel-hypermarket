<template>
    <EntityIndexComponent :entities="products"
                          :routes="routes"
                          :columns="columns"
    ></EntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityIndexComponent from "@/Components/Entity/Index.vue";

export default {
    name: 'AdminProductIndex',
    layout: AdminLayout,
    components: {
        EntityIndexComponent
    },
    props: {
        products: Array,
    },
    data() {
        return {
            routes: {
                create: 'admin.products.create',
                destroy: 'admin.products.destroy',
                edit: 'admin.products.edit',
                show: 'admin.products.show',
                children: {
                    index: 'admin.products.children.index',
                    create: 'admin.products.children.create',
                },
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
                {
                    key: 'price',
                    title: 'Цена',
                    type: 'text',
                    component: 'EntityIndexTextComponent',
                },
                {
                    key: 'quantity',
                    title: 'Количество на складе',
                    type: 'text',
                    component: 'EntityIndexTextComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
