<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
        <div>
            <table class="border-collapse table-auto w-full text-sm">
                <tbody class="bg-white dark:bg-slate-800">
                    <tr>
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400">ID</td>
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400">{{ category.id }}</td>
                    </tr>
                    <tr>
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400">Заголовок</td>
                        <td class="bg-white border-b border-slate-100 dark:border-slate-700 p-4 text-slate-500 dark:text-slate-400">{{ category.title }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";

export default {
    name: 'AdminCategoryShow',
    layout: AdminLayout,
    components: {
        ButtonBackComponent,
    },
    props: {
        category: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.categories.index',
            },
        }
    },
}
</script>

<style scoped>

</style>
