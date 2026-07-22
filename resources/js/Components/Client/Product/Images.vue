<template>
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
</template>

<script>
export default {
    name: 'ClientProductImagesComponent',
    props: {
        product: Object,
    },
    data() {
        return {
            selectedImage: {
                url: this.product.preview_image_url
            }
        }
    }
}
</script>

<style scoped>

</style>
