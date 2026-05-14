<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
        <FormIndexComponent :data="data"
                            :fields="fields"
                            :submitText="submitText"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="updateCategory"
        ></FormIndexComponent>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";

export default {
    name: 'AdminCategoryEdit',
    layout: AdminLayout,
    components: {
        ButtonBackComponent,
        FormIndexComponent,
    },
    props: {
        categories: Array,
        category: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.categories.index',
                update: 'admin.categories.update',
            },
            data: {
                title: this.category.title,
                parent_id: this.category.parent_id,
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
            submitText: 'Редактировать',
        }
    },
    methods: {
        setData(data) {
            this.data = data;
        },
        updateCategory() {
            console.log(this.category);
            axios.patch(route(this.routes.update, this.category.id), this.data)
            .then(result => {
                console.log(result);
            });
        }
    }
}
</script>

<style scoped>

</style>
