<template>
    <tr>
        <template v-for="column in columns">
            <td :class="defaultColumnClass">
                <component :is="column.component"
                           :value="entity[column.key]"
                           :params="getColumnEntityParams(column, entity)"
                ></component>
            </td>
        </template>
        <td :class="defaultColumnClass + ' flex items-center justify-center'">
            <template v-if="withChildren">
                <ButtonCreateChildComponent :routeName="routes.children.create"
                                            :entity="entity"
                ></ButtonCreateChildComponent>
            </template>
            <template v-if="routes.edit">
                <ButtonEditComponent :routeName="routes.edit"
                                     :entity="entity"
                ></ButtonEditComponent>
            </template>
            <template v-if="routes.destroy">
                <ButtonDestroyComponent :routeName="routes.destroy"
                                        :entity="entity"
                                        @destroy-entity="(deletedEntity) => $emit('destroy-entity', deletedEntity)"
                ></ButtonDestroyComponent>
            </template>
        </td>
        <template v-if="withChildren">
            <td :class="defaultColumnClass + ' mx-auto'">
                <svg v-if="isShowChildren"
                     @click="closeEntityChildren"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     class="size-6 cursor-pointer mx-auto"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5"/>
                </svg>
                <svg v-else
                     @click="getEntityChildren"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     class="size-6 cursor-pointer mx-auto"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                </svg>
            </td>
        </template>
    </tr>
</template>

<script>
import AdminEntityIndexShowComponent from "@/Components/Admin/Entity/Index/Show.vue";
import AdminEntityIndexTextComponent from "@/Components/Admin/Entity/Index/Text.vue";
import ButtonCreateChildComponent from "@/Components/Button/CreateChild.vue";
import ButtonDestroyComponent from "@/Components/Button/Destroy.vue";
import ButtonEditComponent from "@/Components/Button/Edit.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import FormFieldComponent from "@/Components/Form/Field.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminEntityIndexItemComponent',
    components: {
        AdminEntityIndexShowComponent,
        AdminEntityIndexTextComponent,
        FormFieldComponent,
        ButtonCreateChildComponent,
        ButtonDestroyComponent,
        ButtonEditComponent,
        FormIndexComponent,
        Link,
    },
    props: {
        entity: Object,
        routes: Object,
        columns: Array,
        entities: Array,
        withChildren: Boolean,
    },
    data() {
        return {
            defaultColumnClass: 'bg-white border-b border-slate-100 dark:border-slate-700 p-4'
                + ' text-slate-500 dark:text-slate-400 text-center',
            isShowChildren: false,
        }
    },
    methods: {
        getColumnEntityParams(column, entity) {
            if (column.type === 'show') {
                return {
                    link: route(this.routes.show, entity.id)
                };
            }
            return null;
        },
        getEntityChildren() {
            axios.get(route(this.routes.children.index, this.entity.id))
            .then(result => {
                console.log(result);
                this.entity.children = result.data;
                this.isShowChildren = true;
            });
        },
        closeEntityChildren() {
            this.isShowChildren = false;
            this.entity.children = null;
        }
    }
}
</script>

<style scoped>

</style>
