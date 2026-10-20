<template>
    <div>
        <div class="flex gap-4 mb-4">
            <template v-if="routes.index">
                <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
            </template>
            <template v-if="routes.edit">
                <ButtonShowEditComponent :routeName="routes.edit" :entity="entity"></ButtonShowEditComponent>
            </template>
            <TitleH1Component :title="title"></TitleH1Component>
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
import AdminEntityShowBooleanComponent from "@/Components/Admin/Entity/Show/Boolean.vue";
import AdminEntityShowTextComponent from "@/Components/Admin/Entity/Show/Text.vue";
import AdminEntityShowEntitiesComponent from "@/Components/Admin/Entity/Show/Entities.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";
import ButtonShowEditComponent from "@/Components/Button/Show/Edit.vue";
import TitleH1Component from "@/Components/Title/H1.vue";

export default {
    name: 'AdminEntityShowComponent',
    components: {
        AdminEntityShowBooleanComponent,
        AdminEntityShowTextComponent,
        AdminEntityShowEntitiesComponent,
        ButtonBackComponent,
        ButtonShowEditComponent,
        TitleH1Component,
    },
    props: {
        title: String,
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
