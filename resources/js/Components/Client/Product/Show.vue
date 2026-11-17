<template>
    <div class="w-3/4 mx-auto">
        <ClientBreadcrumbIndexComponent :routes="routes"
                                        :breadcrumbs="breadcrumbs"
                                        :entity="product"
        ></ClientBreadcrumbIndexComponent>
        <div class="flex items-start mb-4">
            <ClientProductImagesComponent :product="product"></ClientProductImagesComponent>
            <div class="w-1/3">
                <div class="p-4 mb-4 bg-white border border-gray-200">
                    <ClientProductTitleComponent :product="product"></ClientProductTitleComponent>
                    <ClientProductPriceComponent :product="product"></ClientProductPriceComponent>
                    <ClientProductWeightComponent :product="product"></ClientProductWeightComponent>
                    <ClientProductDescriptionComponent :product="product"></ClientProductDescriptionComponent>
                    <ClientProductParameterProductsComponent :routes="routes"
                                                             :product="product"
                                                             :groupedParameterProducts="groupedParameterProducts"
                    ></ClientProductParameterProductsComponent>
                    <ClientCartStoreOrUpdateComponent :routes="routes"
                                                      :product="product"
                    ></ClientCartStoreOrUpdateComponent>
                </div>
                <ClientProductGroupProductsComponent :routes="routes"
                                                     :product="product"
                ></ClientProductGroupProductsComponent>
            </div>
        </div>
        <div class="p-4 bg-white border border-gray-200">
            <ClientProductContentComponent :product="product"></ClientProductContentComponent>
            <ClientProductParametersComponent :product="product"></ClientProductParametersComponent>
        </div>
    </div>
</template>

<script>
import ClientBreadcrumbIndexComponent from "@/Components/Client/Breadcrumb/Index.vue";
import ClientCartStoreOrUpdateComponent from "@/Components/Client/Cart/StoreOrUpdate.vue";
import ClientProductContentComponent from "@/Components/Client/Product/Content.vue";
import ClientProductDescriptionComponent from "@/Components/Client/Product/Description.vue";
import ClientProductGroupProductsComponent from "@/Components/Client/Product/GroupProducts.vue";
import ClientProductImagesComponent from "@/Components/Client/Product/Images.vue";
import ClientProductParameterProductsComponent from "@/Components/Client/Product/ParameterProducts.vue";
import ClientProductParametersComponent from "@/Components/Client/Product/Parameters.vue";
import ClientProductPriceComponent from "@/Components/Client/Product/Price.vue";
import ClientProductTitleComponent from "@/Components/Client/Product/Title.vue";
import ClientProductWeightComponent from "@/Components/Client/Product/Weight.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientProductShowComponent',
    components: {
        ClientBreadcrumbIndexComponent,
        ClientCartStoreOrUpdateComponent,
        ClientProductContentComponent,
        ClientProductDescriptionComponent,
        ClientProductGroupProductsComponent,
        ClientProductImagesComponent,
        ClientProductParameterProductsComponent,
        ClientProductParametersComponent,
        ClientProductPriceComponent,
        ClientProductTitleComponent,
        ClientProductWeightComponent,
        Link,
    },
    props: {
        breadcrumbs: Array,
        product: Object,
        groupedParameterProducts: Array,
    },
    data() {
        return {
            routes: {
                carts: {
                    store: 'client.carts.store',
                    update: 'client.carts.update',
                },
                categories: {
                    index: 'client.categories.index',
                    show: 'client.categories.show',
                },
                products: {
                    show: 'client.products.show',
                },
            }
        }
    }
}
</script>

<style scoped>

</style>
