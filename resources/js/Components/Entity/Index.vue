<template>
    <div>
        <ButtonCreateComponent :routeName="routes.create"></ButtonCreateComponent>
        <div>
            <table class="border-collapse table-auto w-full text-sm">
                <thead class="bg-gray-100 dark:bg-slate-800">
                    <tr>
                        <template v-for="column in columns">
                            <th :class="defaultColumnTitleClass">{{ column.title }}</th>
                        </template>
                        <th :class="defaultColumnTitleClass">Действия</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-slate-800">
                    <tr v-for="entity in entitiesData">
                        <template v-for="column in columns">
                            <td :class="defaultColumnClass">
                                <component :is="column.component"
                                           :value="entity[column.key]"
                                           :params="getColumnEntityParams(column, entity)"
                                ></component>
                            </td>
                        </template>
                        <td :class="defaultColumnClass + ' flex items-center'">
                            <template v-if="routes.createChild">
                                <ButtonCreateChildComponent :routeName="routes.createChild"
                                                            :entityId="entity.id"
                                ></ButtonCreateChildComponent>
                            </template>
                            <template v-if="routes.edit">
                                <ButtonEditComponent :routeName="routes.edit"
                                                     :entityId="entity.id"
                                ></ButtonEditComponent>
                            </template>
                            <template v-if="routes.destroy">
                                <ButtonDestroyComponent :routeName="routes.destroy"
                                                        :entityId="entity.id"
                                                        :entities="entitiesData"
                                                        @change-entities="(updatedEntitiesData) => setEntitiesData(updatedEntitiesData)"
                                ></ButtonDestroyComponent>
                            </template>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import ButtonCreateComponent from "@/Components/Button/Create.vue";
import ButtonCreateChildComponent from "@/Components/Button/CreateChild.vue";
import ButtonDestroyComponent from "@/Components/Button/Destroy.vue";
import ButtonEditComponent from "@/Components/Button/Edit.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import EntityIndexShowComponent from "@/Components/Entity/Index/Show.vue";
import EntityIndexTextComponent from "@/Components/Entity/Index/Text.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'EntityIndexComponent',
    components: {
        ButtonCreateComponent,
        ButtonCreateChildComponent,
        ButtonDestroyComponent,
        ButtonEditComponent,
        FormIndexComponent,
        EntityIndexShowComponent,
        EntityIndexTextComponent,
        Link,
    },
    props: {
        entities: Array,
        routes: Object,
        columns: Array,
    },
    data() {
        return {
            entitiesData: this.entities,
            defaultColumnTitleClass: 'border-b dark:border-slate-600 font-medium p-4 pb-3'
                + ' text-slate-400 dark:text-slate-200 text-left',
            defaultColumnClass: 'bg-white border-b border-slate-100 dark:border-slate-700 p-4'
                + ' text-slate-500 dark:text-slate-400',
        }
    },
    methods: {
        setEntitiesData(entitiesData) {
            this.entitiesData = entitiesData;
        },
        getColumnEntityParams(column, entity) {
            if (column.type === 'show') {
                return {
                    link: route(this.routes.show, entity.id)
                };
            }
            return null;
        }
    }
}
</script>

<style scoped>

</style>
