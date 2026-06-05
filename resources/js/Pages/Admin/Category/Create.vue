<template>
    <EntityCreateComponent :routes="routes"
                           :fields="fields"
                           :values="values"
    ></EntityCreateComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityCreateComponent from "@/Components/Entity/Create.vue";

export default {
    name: 'AdminCategoryCreate',
    layout: AdminLayout,
    components: {
        EntityCreateComponent
    },
    props: {
        categories: Array,
    },
    data() {
        return {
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
