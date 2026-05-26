<template>
    <div>
        <div class="mb-4 flex">
            <div class="mr-2">
                <select v-model="parameterOption.parameterObject"
                        @change.prevent="changeValue"
                        class="border border-gray-200 p-2 pr-8"
                >
                    <option :value="{}" selected>{{ field.placeholder }}</option>
                    <template v-for="value in field.values">
                        <option :value="value">{{ value.title }}</option>
                    </template>
                </select>
            </div>
            <div class="mr-2">
                <input type="text"
                       placeholder="Значение"
                       class="border border-gray-200 p-2"
                       v-model="parameterOption.value"
                >
            </div>
            <div>
                <a href="#"
                   class="inline-block bg-white border border-gray-200 px-3 py-2"
                   @click.prevent="setParameter"
                >+</a>
            </div>
        </div>
        <div class="mb-4">
            <div v-for="parameter in parameters">
                <span :data-parameter-id="parameter.id">{{ parameter.title }} - {{ parameter.value }}</span>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'InputParametersComponent',
    props: [
        'data',
        'field'
    ],
    data() {
        return {
            dataModel: this.data,
            parameters: this.data[this.field.name],
            parameterOption: {
                parameterObject: {},
                value: null,
            },
        }
    },
    methods: {
        changeValue() {
            this.$emit('change-data', this.dataModel);
        },
        setParameter() {
            this.parameters.push({
                id: this.parameterOption.parameterObject.id,
                title: this.parameterOption.parameterObject.title,
                value: this.parameterOption.value,
            });
            this.changeParameters();
        },
        changeParameters() {
            this.dataModel[this.field.name] = this.parameters;
            this.$emit('change-data', this.dataModel);
        }
    }
}
</script>

<style scoped>

</style>
