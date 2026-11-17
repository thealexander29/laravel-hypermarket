<template>
    <AdminEntityCreateComponent :routes="routes"
                                :fields="fields"
                                :values="values"
                                :title="title"
    ></AdminEntityCreateComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityCreateComponent from "@/Components/Admin/Entity/Create.vue";

export default {
    name: 'AdminProductCreate',
    layout: AdminLayout,
    components: {
        AdminEntityCreateComponent
    },
    props: {
        categories: Array,
        productGroups: Array,
        parameters: Array,
    },
    data() {
        return {
            title: 'Добавить продукт',
            routes: {
                index: 'admin.products.index',
                store: 'admin.products.store',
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
                    title: null,
                    article: null,
                    description: null,
                    content: null,
                    price: null,
                    old_price: null,
                    weight: null,
                    quantity: null,
                    category_id: null,
                    product_group_id: null,
                },
                images: [],
                parameters: [],
            },
        }
    }
}
</script>

<style scoped>

</style>
