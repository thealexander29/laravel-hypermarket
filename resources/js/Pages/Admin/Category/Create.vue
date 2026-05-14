<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
        <FormIndexComponent :data="data"
                            :fields="fields"
                            :submitText="submitText"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="storeCategory"
        ></FormIndexComponent>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";

export default {
    name: 'AdminCategoryCreate',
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
            routes: {
                index: 'admin.categories.index',
                store: 'admin.categories.store',
            },
            data: {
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
        setData(data) {
            this.data = data;
        },
        storeCategory() {
            console.log(this.data);
            axios.post(route(this.routes.store), this.data)
            .then(result => {
                console.log(result);
            });
        }
    }
}
</script>

<style scoped>

</style>
