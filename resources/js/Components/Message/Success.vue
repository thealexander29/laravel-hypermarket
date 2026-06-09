<template>
    <div v-if="success" class="p-4 bg-green-100 mb-4">
        {{ message }}
    </div>
</template>

<script>
export default {
    name: 'MessageSuccessComponent',
    props: {
        success: Boolean,
        message: String,
    }
}
</script>

<style scoped>

</style>
