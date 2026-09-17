<template>
    <div>
        <div class="flex gap-4 mb-4">
            <template v-if="routes.create">
                <ButtonCreateComponent :routeName="routes.create"></ButtonCreateComponent>
            </template>
            <TitleH1Component :title="title"></TitleH1Component>
        </div>
        <div>
            <table class="border-collapse border border-gray-200 table-auto w-full text-sm">
                <thead class="bg-gray-100 dark:bg-slate-800">
                    <tr>
                        <template v-for="column in columns">
                            <th :class="defaultColumnTitleClass">{{ column.title }}</th>
                        </template>
                        <th :class="defaultColumnTitleClass">Действия</th>
                        <template v-if="withChildren">
                            <th :class="defaultColumnTitleClass">Дочерние элементы</th>
                        </template>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-slate-800">
                    <template v-for="entity in entitiesData">
                        <AdminEntityIndexItemComponent :entity="entity"
                                                  :routes="routes"
                                                  :columns="columns"
                                                  :entities="entitiesData"
                                                  :withChildren="withChildren"
                                                  @destroy-entity="(deletedEntity) => destroyEntity(deletedEntity)"
                        ></AdminEntityIndexItemComponent>
                        <template v-for="child in entity.children">
                            <AdminEntityIndexItemComponent :entity="child"
                                                      :routes="routes"
                                                      :columns="columns"
                                                      :entities="entitiesData"
                                                      :withChildren="withChildren"
                                                      @destroy-entity="(deletedChild) => destroyChild(deletedChild)"
                            ></AdminEntityIndexItemComponent>
                        </template>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script>
import AdminEntityIndexItemComponent from "@/Components/Admin/Entity/Index/Item.vue";
import ButtonCreateComponent from "@/Components/Button/Create.vue";
import TitleH1Component from "@/Components/Title/H1.vue";

export default {
    name: 'AdminEntityIndexComponent',
    components: {
        TitleH1Component,
        AdminEntityIndexItemComponent,
        ButtonCreateComponent,
    },
    props: {
        title: String,
        entities: Array,
        routes: Object,
        columns: Array,
    },
    data() {
        return {
            entitiesData: this.entities,
            defaultColumnTitleClass: 'border-b dark:border-slate-600 font-medium p-4 pb-3'
                + ' text-slate-400 dark:text-slate-200 text-center',
            withChildren: this.routes.children && this.routes.children.index.length > 0,
            entityChildrenData: [],
        }
    },
    methods: {
        destroyEntity(entity) {
            this.entitiesData = this.entitiesData.filter(currentEntity => currentEntity.id !== entity.id);
        },
        destroyChild(child) {
            this.entitiesData.forEach(entityData => {
                if (entityData.id === child.parent_id) {
                    entityData.children = entityData.children.filter(currentChild => currentChild.id !== child.id);
                }
            });
        }
    }
}
</script>

<style scoped>

</style>
