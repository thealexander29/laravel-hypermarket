<template>
    <div class="mb-2 flex items-center">
        <input v-model="filtersModel.integer.from[parameter.id]"
               type="number"
               placeholder="От"
               class="border border-gray-200 p-2 mr-2 w-1/3"
               @change.prevent="changeValue"
        >
        <input v-model="filtersModel.integer.to[parameter.id]"
               type="number"
               placeholder="До"
               class="border border-gray-200 p-2 w-1/3"
               @change.prevent="changeValue"
        >
    </div>
</template>

<script>
export default {
    name: 'ClientParameterIntegerComponent',
    props: {
        filters: Object,
        parameter: Object,
        parameterTypes: Object,
    },
    data() {
        return {
            filtersModel: this.filters,
        }
    },
    methods: {
        changeValue() {
            this.$emit('change-filters', this.filtersModel);
        }
    }
}
</script>

<style scoped>

</style>
