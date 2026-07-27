<template>
    <div class="grid grid-cols-3 gap-4">
        <template v-for="product in products">
            <ClientProductItemComponent :routes="routes"
                                        :product="product"
            ></ClientProductItemComponent>
        </template>
    </div>
</template>

<script>
import ClientProductItemComponent from "@/Components/Client/Product/Item.vue";

export default {
    name: 'ClientProductIndexComponent',
    components: {
        ClientProductItemComponent,
    },
    props: {
        products: Array,
    },
    data() {
        return {
            routes: {
                carts: {
                    store: 'client.carts.store',
                    update: 'client.carts.update',
                },
                products: {
                    show: 'client.products.show',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
