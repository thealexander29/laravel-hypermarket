<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <ClientBreadcrumbIndexComponent :routes="routes"
                                            :breadcrumbs="breadcrumbs"
                                            :entity="product"
            ></ClientBreadcrumbIndexComponent>
            <div class="flex items-start mb-4">
                <div class="flex mr-4 p-4 bg-white border border-gray-200 w-2/3">
                    <div style="width: 100px" class="mr-4">
                        <div v-for="image in product.images" class="mb-4">
                            <img @click="selectedImage = image"
                                 :src="image.url"
                                 :alt="product.title"
                                 class="cursor-pointer"
                            >
                        </div>
                    </div>
                    <div v-if="selectedImage" class="w-3/4">
                        <img :src="selectedImage.url" :alt="product.title">
                    </div>
                </div>
                <div class="w-1/3">
                    <div class="p-4 mb-4 bg-white border border-gray-200">
                        <div class="mb-4">
                            <h3 class="text-lg">{{ product.title }}</h3>
                        </div>
                        <div class="mb-4">
                            <span :class="[
                                'mr-4',
                                product.old_price ? 'text-red-600' : ''
                            ]">{{ product.price }}</span>
                            <span v-if="product.old_price"
                                  class="line-through"
                            >{{ product.old_price }}</span>
                        </div>
                        <div class="mb-4">
                            <p class="text-sm text-gray-700">{{ product.description }}</p>
                        </div>
                        <div v-if="groupedParameterProducts.length > 0" class="mb-4">
                            <div v-for="groupedParameterProduct in groupedParameterProducts"
                                 class="mb-2 pb-4 border-b border-gray-200"
                            >
                                <div class="mb-4">
                                    <h3 class="text-lg">{{ groupedParameterProduct.title }}</h3>
                                </div>
                                <div>
                                    <Link v-for="parameterProduct in groupedParameterProduct.parameter_products"
                                          :href="route(routes.productShow, parameterProduct.product_id)"
                                          :class="[
                                              parameterProduct.product_id === product.id
                                                ? 'text-white bg-sky-600'
                                                : 'text-sky-600',
                                              'inline-block mb-2 mr-2 p-2 border border-sky-600 border-rounded'
                                          ]"
                                    >{{ parameterProduct.value }}</Link>
                                </div>
                            </div>
                        </div>
                        <div>
                            <input type="number"
                                   value="1"
                            >
                            <a href="#"
                               class="inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white"
                            >Купить</a>
                        </div>
                    </div>
                    <div v-if="product.group_products.length > 0"
                         class="p-4 bg-white border border-gray-200"
                    >
                        <div class="mb-4">
                            <h3 class="text-lg">Другие варианты</h3>
                        </div>
                        <div class="grid grid-cols-4 gap-4">
                            <Link v-for="groupProduct in product.group_products"
                                  :href="route(routes.productShow, groupProduct.id)"
                            >
                                <img :src="groupProduct.preview_image_url" :alt="groupProduct.title">
                                <div class="text-sm text-center">
                                    <div :class="groupProduct.old_price ? 'text-red-600' : ''"
                                    >{{ groupProduct.price }}</div>
                                    <div v-if="groupProduct.old_price"
                                          class="line-through"
                                    >{{ groupProduct.old_price }}</div>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-white border border-gray-200">
                <div class="mb-4 pb-4 border-b border-gray-200">
                    <h3 class="text-lg mb-2">Описание</h3>
                    <p>{{ product.content }}</p>
                </div>
                <div>
                    <h3 class="text-lg mb-2">Характеристики</h3>
                    <div>
                        <div v-for="parameter in product.parameters" class="flex items-center">
                            <div class="mr-2">
                            <span>{{ parameter.title }}:
                                <span v-if="parameter.label === parameterTypes.color"
                                      v-for="value in parameter.values"
                                      class="mr-1 border border-gray-400"
                                      :style="`background: ${value};
                                            display: inline-block;
                                            width: 32px;
                                            height: 16px;
                                      `"
                                ></span>
                                <span v-else
                                      v-for="value in parameter.values"
                                      class="mr-1"
                                >{{ value }} </span>
                            </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientBreadcrumbIndexComponent from "@/Components/Client/Breadcrumb/Index.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientProductShow',
    components: {
        ClientBreadcrumbIndexComponent,
        Link,
    },
    layout: ClientLayout,
    props: {
        breadcrumbs: Array,
        product: Object,
        groupedParameterProducts: Array,
    },
    data() {
        return {
            routes: {
                categoryIndex: 'client.categories.index',
                breadcrumb: 'client.categories.products.index',
                productShow: 'client.products.show',
            },
            parameterTypes: {
                color: 'color',
            },
            selectedImage: {
                url: this.product.preview_image_url
            }
        }
    }
}
</script>

<style scoped>

</style>
