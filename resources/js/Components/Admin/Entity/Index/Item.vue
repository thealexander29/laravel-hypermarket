<template>
    <tr>
        <template v-for="column in columns">
            <td :class="columnClass">
                <component :is="column.component"
                           :value="entity[column.key]"
                           :params="getColumnEntityParams(column, entity)"
                ></component>
            </td>
        </template>
        <td :class="columnClass">
            <div class="flex items-center justify-center">
                <template v-if="routes.replicate && withChildren && isChild === false">
                    <ButtonIndexReplicateComponent :routeName="routes.replicate"
                                                   :entity="entity"
                    ></ButtonIndexReplicateComponent>
                </template>
                <template v-if="routes.edit">
                    <ButtonIndexEditComponent :routeName="routes.edit"
                                              :entity="entity"
                    ></ButtonIndexEditComponent>
                </template>
                <template v-if="routes.destroy">
                    <ButtonIndexDestroyComponent :routeName="routes.destroy"
                                                 :entity="entity"
                                                 @destroy-entity="(deletedEntity) => $emit('destroy-entity', deletedEntity)"
                    ></ButtonIndexDestroyComponent>
                </template>
            </div>
        </td>
        <template v-if="withChildren">
            <td :class="columnClass">
                <div v-if="entity.has_children" class="mx-auto">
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
                </div>
            </td>
        </template>
    </tr>
</template>

<script>
import AdminEntityIndexImageComponent from "@/Components/Admin/Entity/Index/Image.vue";
import AdminEntityIndexShowComponent from "@/Components/Admin/Entity/Index/Show.vue";
import AdminEntityIndexTextComponent from "@/Components/Admin/Entity/Index/Text.vue";
import ButtonIndexDestroyComponent from "@/Components/Button/Index/Destroy.vue";
import ButtonIndexEditComponent from "@/Components/Button/Index/Edit.vue";
import ButtonIndexReplicateComponent from "@/Components/Button/Index/Replicate.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import FormFieldComponent from "@/Components/Form/Field.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminEntityIndexItemComponent',
    components: {
        AdminEntityIndexImageComponent,
        AdminEntityIndexShowComponent,
        AdminEntityIndexTextComponent,
        FormFieldComponent,
        ButtonIndexDestroyComponent,
        ButtonIndexEditComponent,
        ButtonIndexReplicateComponent,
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
            defaultColumnClass: 'border-b border-slate-100 dark:border-slate-700 p-4'
                + ' text-slate-500 dark:text-slate-400 text-center ',
            defaultMainColumnClass: 'bg-white',
            defaultChildColumnClass: 'bg-gray-100',
            isShowChildren: false,
            isChild: this.entity.parent_id > 0,
            columnClass: this.defaultColumnClass,
        }
    },
    mounted() {
        this.getColumnClass();
    },
    methods: {
        getColumnClass() {
            if (this.withChildren) {
                this.columnClass = this.defaultColumnClass + (this.isChild
                    ? this.defaultChildColumnClass
                    : this.defaultMainColumnClass);
                return;
            }
            this.columnClass = this.defaultColumnClass + this.defaultMainColumnClass;
        },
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
