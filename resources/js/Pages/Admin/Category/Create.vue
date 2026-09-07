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
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminCategoryCreate',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent,
        AdminEntityCreateComponent
    },
    props: {
        categories: Array,
    },
    data() {
        return {
            title: 'Добавить категорию',
            routes: {
                index: 'admin.categories.index',
                store: 'admin.categories.store',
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
                    append: true,
                    component: 'InputSelectComponent'
                },
            ],
            values: {
                title: null,
                parent_id: null,
            },
        }
    }
}
</script>

<style scoped>

</style>
