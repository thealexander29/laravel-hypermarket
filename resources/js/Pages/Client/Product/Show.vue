<template>
    <article class="w-3/4 bg-gray-50 p-4">
        <div class="flex">
            <div>
                <div>
                    <img :src="product.preview_image_url" :alt="product.title">
                </div>
            </div>
            <div>
                <div>
                    <h3>{{ product.title }}</h3>
                </div>
                <div>
                    <span>{{ product.price }}</span>
                    <span>{{ product.old_price }}</span>
                </div>
                <div>
                    <p>{{ product.description }}</p>
                </div>
            </div>
        </div>
        <div>
            <p>{{ product.content }}</p>
        </div>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";

export default {
    name: 'ClientProductShow',
    components: {
    },
    layout: ClientLayout,
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
