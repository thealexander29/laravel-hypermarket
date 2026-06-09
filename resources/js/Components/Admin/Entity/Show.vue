<template>
    <div>
        <div class="flex items-center">
            <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
            <ButtonShowEditComponent :routeName="routes.edit" :entity="entity"></ButtonShowEditComponent>
        </div>
        <div>
            <table class="border-collapse table-auto w-full text-sm">
                <tbody class="bg-white dark:bg-slate-800">
                    <template v-for="row in rows">
                        <tr>
                            <td :class="defaultColumnClass">{{ row.title }}</td>
                            <td :class="defaultColumnClass">
                                <component :is="row.component"
                                           :value="entity[row.key]"
                                ></component>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import AdminEntityShowTextComponent from "@/Components/Admin/Entity/Show/Text.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";
import ButtonShowEditComponent from "@/Components/Button/Show/Edit.vue";

export default {
    name: 'AdminEntityShowComponent',
    components: {
        AdminEntityShowTextComponent,
        ButtonBackComponent,
        ButtonShowEditComponent,
    },
    props: {
        entity: Object,
        routes: Object,
        rows: Array,
    },
    data() {
        return {
            defaultColumnClass: 'bg-white border-b border-slate-100 dark:border-slate-700 p-4'
                + ' text-slate-500 dark:text-slate-400',
        }
    },
}
</script>

<style scoped>

</style>
