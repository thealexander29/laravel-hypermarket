<template>
    <aside class="w-1/4 bg-gray-900 min-h-screen">
        <nav class="p-4">
            <div>
                <template v-for="parameter in parameters">
                    <div class="mb-4 pb-4 border-b border-gray-600">
                        <div>
                            <h3 class="text-white mb-2">{{ parameter.title }}</h3>
                        </div>
                        <div>
                            <template v-if="parameter.filter_type_title === filterTypes.integer">
                                <div class="mb-2 flex items-center">
                                    <input v-model="filters.integer.from[parameter.id]"
                                           type="text"
                                           placeholder="От"
                                           class="border border-gray-200 p-2"
                                    >
                                    <input v-model="filters.integer.to[parameter.id]"
                                           type="text"
                                           placeholder="До"
                                           class="border border-gray-200 p-2"
                                    >
                                </div>
                            </template>
                            <template v-if="parameter.filter_type_title === filterTypes.select">
                                <select v-model="filters.select[parameter.id]">
                                    <template v-for="value in parameter.values">
                                        <option :value="value">{{ value }}</option>
                                    </template>
                                </select>
                            </template>
                            <template v-if="parameter.filter_type_title === filterTypes.checkbox">
                                <div v-for="value in parameter.values"
                                     class="mb-2 flex items-center"
                                >
                                    <input @change="setCheckboxFilter(parameter, value)"
                                           type="checkbox"
                                           :value="value"
                                           :id="`filter-${parameter.id}-${value}`"
                                           class="mr-2"
                                    >
                                    <label class="text-sm text-gray-300"
                                           :for="`filter-${parameter.id}-${value}`"
                                    >{{ value }}</label>
                                </div>
                            </template>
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
        </nav>
    </aside>
    <article class="w-3/4 bg-gray-50 p-4">
        <div class="mb-4">
            <template v-for="breadcrumb in breadcrumbs">
                <Link :href="route(routes.productIndex, breadcrumb.id)">{{ breadcrumb.title }}</Link>
                <span> / </span>
            </template>
            <span>{{ category.title }}</span>
        </div>
        <ClientProductIndexComponent :products="products"></ClientProductIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientProductIndexComponent from "@/Components/Client/Product/Index.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientCategoryProductIndex',
    components: {
        ClientProductIndexComponent,
        Link,
    },
    layout: ClientLayout,
    props: {
        breadcrumbs: Array,
        category: Object,
        parameters: Array,
        products: Array,
    },
    data() {
        return {
            routes: {
                productIndex: 'client.categories.products.index',
            },
            filterTypes: {
                integer: 'integer',
                select: 'select',
                checkbox: 'checkbox',
            },
            filters: {
                integer: {
                    from: {},
                    to: {},
                },
                select: {},
                checkbox: {},
            },
        }
    },
    methods: {
        setCheckboxFilter(parameter, value) {
            if (typeof this.filters.checkbox[parameter.id] === 'undefined') {
                this.filters.checkbox[parameter.id] = [];
            }
            this.toggleItem(this.filters.checkbox[parameter.id], value);
        },
        toggleItem(values, value) {
            let index = values.indexOf(value);
            index === -1 ? values.push(value) : values.splice(index, 1);
        },
        submitFilter() {
            console.log(this.filters);
        }
    }
}
</script>

<style scoped>

</style>
