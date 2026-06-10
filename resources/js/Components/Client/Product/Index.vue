<template>
    <div class="grid grid-cols-3 gap-4">
        <template v-for="product in products">
            <ClientProductItemComponent :product="product"></ClientProductItemComponent>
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
    }
}
</script>

<style scoped>

</style>
