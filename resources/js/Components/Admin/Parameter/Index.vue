<template>
    <div class="mb-4">
        <div v-for="parameter in parameters" class="flex items-center mb-2">
            <div class="mr-2"
                 :data-parameter-id="parameter.id"
            >
                {{ parameter.title }} - {{ parameter.value }}
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AdminParameterIndexComponent',
    props: {
        parameters: Array,
    }
}
</script>

<style scoped>

</style>
