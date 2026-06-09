<template>
    <img :src="value" :alt="value" class="w-16 h-16 mx-auto">
</template>

<script>
export default {
    name: 'AdminEntityIndexImageComponent',
    props: {
        value: String,
        params: Object,
    }
}
</script>

<style scoped>

</style>
