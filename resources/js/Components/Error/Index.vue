<template>
    <div>
        <div v-if="errors" class="text-red-600">
            <p v-for="error in errors">{{ error }}</p>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ErrorIndexComponent',
    props: {
        errors: Array,
    }
}
</script>

<style scoped>

</style>
