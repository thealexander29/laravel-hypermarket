<template>
    <div class="mt-4 mb-4">
        <div class="grid grid-cols-3">
            <div v-for="image in images">
                <img :src="image.url"
                     :alt="alt"
                     class="mb-2"
                >
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AdminImageIndexComponent',
    props: {
        images: Array,
        alt: String,
    }
}
</script>

<style scoped>

</style>
