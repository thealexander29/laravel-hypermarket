<template>
    <AdminEntityIndexComponent :entities="products"
                               :routes="routes"
                               :columns="columns"
                               :title="title"
    ></AdminEntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminProductIndex',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent
    },
    props: {
        products: Array,
    },
    data() {
        return {
            title: 'Продукты',
            routes: {
                create: 'admin.products.create',
                destroy: 'admin.products.destroy',
                edit: 'admin.products.edit',
                show: 'admin.products.show',
                children: {
                    index: 'admin.products.children.index',
                },
                replicate: 'admin.products.replicate',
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
                {
                    key: 'preview_image_url',
                    title: 'Изображение',
                    type: 'image',
                    component: 'AdminEntityIndexImageComponent',
                },
                {
                    key: 'article',
                    title: 'Артикул',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'price',
                    title: 'Цена',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'old_price',
                    title: 'Старая цена',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'quantity',
                    title: 'Количество на складе',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
