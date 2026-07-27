<template>
    <img class="w-12 mx-auto" :src="value" :alt="value">
</template>

<script>
export default {
    name: 'ClientCartIndexImageComponent',
    props: {
        value: String,
    }
}
</script>

<style scoped>

</style>
