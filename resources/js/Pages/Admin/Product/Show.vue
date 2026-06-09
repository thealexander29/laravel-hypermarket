<template>
    <AdminEntityShowComponent :entity="product"
                         :routes="routes"
                         :rows="rows"
    ></AdminEntityShowComponent>
    <div>
        <div class="flex justify-between">
            <div v-for="image in product.images">
                <img :src="image.url" :alt="product.title">
            </div>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminProductShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent
    },
    props: {
        product: Object,
    },
    data() {
        return {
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
            ],
        }
    },
}
</script>

<style scoped>

</style>
