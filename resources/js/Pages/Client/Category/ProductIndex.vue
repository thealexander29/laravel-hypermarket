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
                            <template v-if="parameter.filter_type_title === filterTypes.checkbox">
                                <div class="mb-2 flex items-center">
                                    <input type="checkbox"
                                           value="check1"
                                           id="check1"
                                           class="mr-2"
                                    >
                                    <label class="text-sm text-gray-300"
                                           for="check1"
                                    >Check1</label>
                                </div>
                                <div class="mb-2 flex items-center">
                                    <input type="checkbox"
                                           value="check2"
                                           id="check2"
                                           class="mr-2"
                                    >
                                    <label class="text-sm text-gray-300" for="check2">Check2</label>
                                </div>
                            </template>
                            <template v-if="parameter.filter_type_title === filterTypes.integer">
                                <div class="mb-2 flex items-center">
                                    <input type="text"
                                           placeholder="От"
                                           class="border border-gray-200 p-2"
                                    >
                                    <input type="text"
                                           placeholder="До"
                                           class="border border-gray-200 p-2"
                                    >
                                </div>
                            </template>
                            <template v-if="parameter.filter_type_title === filterTypes.select">
                                <select>
                                    <option value="select1">Select1</option>
                                    <option value="select2">Select2</option>
                                </select>
                            </template>
                        </div>
                    </div>
                </template>
                <div>
                    <a href="#"
                       class="block text-center text-gray-300 bg-indigo-800 border border-indigo-900 px-3 py-2"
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
                checkbox: 'checkbox',
                integer: 'integer',
                select: 'select',
            }
        }
    }
}
</script>

<style scoped>

</style>
