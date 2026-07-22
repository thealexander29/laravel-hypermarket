<template>
    <div>
        <template v-for="parameter in parameters">
            <div class="mb-4 pb-4 border-b border-gray-600">
                <div>
                    <h3 class="text-white mb-2">{{ parameter.title }}</h3>
                </div>
                <div v-if="filterTypes[parameter.filter_type_title]">
                    <component :is="filterTypes[parameter.filter_type_title]"
                               :filters="filters"
                               :parameter="parameter"
                               :parameterTypes="parameterTypes"
                               @change-filters="(newFilters) => setFilters(newFilters)"
                    ></component>
                </div>
            </div>
        </template>
        <div>
            <a href="#"
               class="block text-center text-gray-300 bg-indigo-800 border border-indigo-900 px-3 py-2"
               @click.prevent="submitFilter"
            >Фильтр</a>
        </div>
    </div>
</template>

<script>
import ClientParameterIntegerComponent from "@/Components/Client/Parameter/Integer.vue";
import ClientParameterSelectComponent from "@/Components/Client/Parameter/Select.vue";
import ClientParameterCheckboxComponent from "@/Components/Client/Parameter/Checkbox.vue";

export default {
    name: 'ClientProductFilterComponent',
    components: {
        ClientParameterIntegerComponent,
        ClientParameterSelectComponent,
        ClientParameterCheckboxComponent,
    },
    props: {
        routes: Object,
        category: Object,
        parameters: Array,
    },
    data() {
        return {
            filterTypes: {
                integer: 'ClientParameterIntegerComponent',
                select: 'ClientParameterSelectComponent',
                checkbox: 'ClientParameterCheckboxComponent',
            },
            filters: {
                integer: {
                    from: {},
                    to: {},
                },
                select: {},
                checkbox: {},
            },
            parameterTypes: {
                color: 'color',
            },
        }
    },
    methods: {
        setFilters(filters) {
            this.filters = filters;
        },
        submitFilter() {
            this.cleanFilter();
            axios.get(route(this.routes.categories.show, this.category.id), {
                params: this.filters
            })
            .then(result => {
                console.log(result);
                this.$emit('set-products', result.data);
            })
            .catch(error => {
                console.log(error.response);
            });
        },
        cleanFilter() {
            this.cleanObject(this.filters.integer.from);
            this.cleanObject(this.filters.integer.to);
        },
        cleanObject(object) {
            Object.keys(object).forEach(key => {
                if (!object[key]) {
                    delete object[key];
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
