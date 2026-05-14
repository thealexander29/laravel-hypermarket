<template>
    <div>
        <ButtonCreateComponent :routeName="routes.create"></ButtonCreateComponent>
        <div>
            <table class="border-collapse table-auto w-full text-sm">
                <thead class="bg-gray-100 dark:bg-slate-800">
                    <tr>
                        <th class="border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200 text-left">ID</th>
                        <th class="border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200 text-left">Заголовок</th>
                        <th class="border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200 text-left">Действия</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-slate-800">
                    <tr v-for="category in categoriesData">
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400">{{ category.id }}</td>
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400">
                            <Link :href="route(routes.show, category.id)">{{ category.title }}</Link>
                        </td>
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400 flex">
                            <ButtonEditComponent :routeName="routes.edit"
                                                 :entityId="category.id"
                            ></ButtonEditComponent>
                            <ButtonDestroyComponent :routeName="routes.destroy"
                                                    :entityId="category.id"
                                                    :entities="categoriesData"
                                                    @change-entities="(updatedCategoriesData) => setCategoriesData(updatedCategoriesData)"
                            ></ButtonDestroyComponent>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonCreateComponent from "@/Components/Button/Create.vue";
import ButtonDestroyComponent from "@/Components/Button/Destroy.vue";
import ButtonEditComponent from "@/Components/Button/Edit.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminCategoryIndex',
    layout: AdminLayout,
    components: {
        FormIndexComponent,
        ButtonCreateComponent,
        ButtonDestroyComponent,
        ButtonEditComponent,
        Link,
    },
    props: {
        categories: Array,
    },
    data() {
        return {
            routes: {
                create: 'admin.categories.create',
                edit: 'admin.categories.edit',
                destroy: 'admin.categories.destroy',
                show: 'admin.categories.show',
            },
            categoriesData: this.categories,
        }
    },
    methods: {
        setCategoriesData(categoriesData) {
            this.categoriesData = categoriesData;
        }
    }
}
</script>

<style scoped>

</style>
