<template>
    <AdminEntityEditComponent :entity="product"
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
    name: 'AdminProductEdit',
    layout: AdminLayout,
    components: {
        AdminEntityEditComponent
    },
    props: {
        product: Object,
        categories: Array,
        productGroups: Array,
        parameters: Array,
    },
    data() {
        return {
            title: 'Редактировать продукт',
            routes: {
                index: 'admin.products.index',
                update: 'admin.products.update',
            },
            fields: [
                {
                    name: 'product',
                    type: 'object',
                    fields: [
                        {
                            name: 'title',
                            type: 'text',
                            placeholder: 'Заголовок',
                            component: 'InputTextComponent'
                        },
                        {
                            name: 'article',
                            type: 'text',
                            placeholder: 'Артикул',
                            component: 'InputTextComponent'
                        },
                        {
                            name: 'description',
                            type: 'textarea',
                            placeholder: 'Описание',
                            component: 'InputTextareaComponent'
                        },
                        {
                            name: 'content',
                            type: 'textarea',
                            placeholder: 'Контент',
                            component: 'InputTextareaComponent'
                        },
                        {
                            name: 'price',
                            type: 'number',
                            placeholder: 'Цена',
                            min: 0,
                            component: 'InputNumberComponent'
                        },
                        {
                            name: 'old_price',
                            type: 'number',
                            placeholder: 'Старая цена',
                            min: 0,
                            component: 'InputNumberComponent'
                        },
                        {
                            name: 'weight',
                            type: 'number',
                            placeholder: 'Вес (в граммах)',
                            min: 1,
                            component: 'InputNumberComponent'
                        },
                        {
                            name: 'quantity',
                            type: 'number',
                            placeholder: 'Количество на складе',
                            min: 0,
                            component: 'InputNumberComponent'
                        },
                        {
                            name: 'category_id',
                            type: 'select',
                            placeholder: 'Категория',
                            values: this.categories,
                            component: 'InputSelectComponent'
                        },
                        {
                            name: 'product_group_id',
                            type: 'select',
                            placeholder: 'Группа продуктов',
                            values: this.productGroups,
                            component: 'InputSelectComponent'
                        },
                    ]
                },
                {
                    name: 'images',
                    name_current: 'images_current',
                    name_clear: 'images_clear',
                    type: 'image',
                    placeholder: 'Изображения',
                    component: 'InputFileMultipleComponent'
                },
                {
                    name: 'parameters',
                    type: 'select',
                    placeholder: 'Параметры',
                    values: this.parameters,
                    component: 'InputParametersComponent'
                },
            ],
            values: {
                product: {
                    title: this.product.title,
                    article: this.product.article,
                    description: this.product.description,
                    content: this.product.content,
                    price: this.product.price,
                    old_price: this.product.old_price,
                    weight: this.product.weight,
                    quantity: this.product.quantity,
                    category_id: this.product.category_id,
                    product_group_id: this.product.product_group_id,
                },
                images: [],
                images_current: this.product.images,
                images_clear: [],
                parameters: this.product.parameters,
            },
        }
    }
}
</script>

<style scoped>

</style>
