<template>
    <EntityEditComponent :entity="category"
                         :routes="routes"
                         :fields="fields"
                         :values="values"
    ></EntityEditComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityEditComponent from "@/Components/Entity/Edit.vue";

export default {
    name: 'AdminCategoryEdit',
    layout: AdminLayout,
    components: {
        EntityEditComponent
    },
    props: {
        category: Object,
        categories: Array,
    },
    data() {
        return {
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
