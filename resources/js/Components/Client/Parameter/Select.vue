<template>
    <select v-model="filtersModel.select[parameter.id]"
            class="w-2/3"
            @change.prevent="changeValue"
    >
        <option :value="null" selected>Не выбрано</option>
        <template v-for="value in parameter.values">
            <option :value="value">{{ value }}</option>
        </template>
    </select>
</template>

<script>
export default {
    name: 'ClientParameterSelectComponent',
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
