<template>
    <div>
        <div v-for="value in parameter.values"
             class="mb-2 flex items-center"
        >
            <input @change="changeParameterValue(parameter, value)"
                   type="checkbox"
                   :value="value"
                   :id="`filter-${parameter.id}-${value}`"
                   class="mr-2"
            >
            <label v-if="parameter.label === parameterTypes.color"
                   :style="`background: ${value};
                        display: block;
                        width: 32px;
                        height: 16px;
                        border: 1px white solid;
                   `"
            ></label>
            <label v-else
                   class="text-sm text-gray-300"
                   :for="`filter-${parameter.id}-${value}`"
            >{{ value }}</label>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientParameterCheckboxComponent',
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
        changeParameterValue(parameter, value) {
            if (typeof this.filtersModel.checkbox[parameter.id] === 'undefined') {
                this.filtersModel.checkbox[parameter.id] = [];
            }
            this.toggleItem(this.filtersModel.checkbox[parameter.id], value);
            this.$emit('change-filters', this.filtersModel);
        },
        toggleItem(values, value) {
            let index = values.indexOf(value);
            index === -1 ? values.push(value) : values.splice(index, 1);
        },
    }
}
</script>

<style scoped>

</style>
