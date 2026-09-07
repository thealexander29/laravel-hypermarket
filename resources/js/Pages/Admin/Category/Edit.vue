<template>
    <AdminEntityEditComponent :entity="category"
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
    name: 'AdminCategoryEdit',
    layout: AdminLayout,
    components: {
        AdminEntityEditComponent
    },
    props: {
        category: Object,
        categories: Array,
    },
    data() {
        return {
            title: 'Редактировать категорию',
            routes: {
                index: 'admin.categories.index',
                update: 'admin.categories.update',
            },
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    placeholder: 'Заголовок',
                    component: 'InputTextComponent'
                },
                {
                    name: 'parent_id',
                    type: 'select',
                    placeholder: 'Родительская категория',
                    values: this.categories,
                    component: 'InputSelectComponent'
                },
            ],
            values: {
                title: this.category.title,
                parent_id: this.category.parent_id,
            },
        }
    }
}
</script>

<style scoped>

</style>
