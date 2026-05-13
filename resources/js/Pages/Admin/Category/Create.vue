<template>
    <div>
        <ButtonBackComponent :routeName="indexRouteName"></ButtonBackComponent>
        <FormIndexComponent :form="category"
                            :fields="fields"
                            :submitText="submitText"
                            @change-form="(updatedCategory) => setCategory(updatedCategory)"
                            @submit-form="storeCategory"
        ></FormIndexComponent>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";

export default {
    name: 'AdminCategoryIndex',
    layout: AdminLayout,
    components: {
        ButtonBackComponent,
        FormIndexComponent,
    },
    props: {
        categories: Array,
    },
    data() {
        return {
            indexRouteName: 'admin.categories.index',
            category: {
                title: null,
                parent_id: null,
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
            submitText: 'Добавить',
        }
    },
    methods: {
        setCategory(category) {
            this.category = category;
        },
        storeCategory() {
            console.log(this.category);
            axios.post(route('admin.categories.store'), this.category)
            .then(result => {
                console.log(result);
            });
        }
    }
}
</script>

<style scoped>

</style>
