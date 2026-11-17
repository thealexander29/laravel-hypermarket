<template>
    <div>
        <AdminEntityShowComponent :entity="product"
                                  :routes="routes"
                                  :rows="rows"
                                  :title="title"
        ></AdminEntityShowComponent>
        <AdminImageIndexComponent :images="product.images"
                                  :alt="product.title"
        ></AdminImageIndexComponent>
        <AdminParameterIndexComponent :parameters="product.parameters"
        ></AdminParameterIndexComponent>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";
import AdminImageIndexComponent from "@/Components/Admin/Image/Index.vue";
import AdminParameterIndexComponent from "@/Components/Admin/Parameter/Index.vue";

export default {
    name: 'AdminProductShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent,
        AdminImageIndexComponent,
        AdminParameterIndexComponent,
    },
    props: {
        product: Object,
    },
    data() {
        return {
            title: this.product.title,
            routes: {
                destroy: 'admin.products.destroy',
                edit: 'admin.products.edit',
                index: 'admin.products.index',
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
                {
                    key: 'article',
                    title: 'Артикул',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'description',
                    title: 'Описание',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'content',
                    title: 'Контент',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'price',
                    title: 'Цена',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'old_price',
                    title: 'Старая цена',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'weight',
                    title: 'Вес (в граммах)',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'quantity',
                    title: 'Количество на складе',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'category_id',
                    title: 'ID категории',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'product_group_id',
                    title: 'ID группы продуктов',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'parent_id',
                    title: 'ID родительского продукта',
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
