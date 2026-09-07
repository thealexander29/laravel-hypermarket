<template>
    <div>
        <div class="mb-4 flex">
            <div class="mr-2">
                <select v-model="parameterOption.parameterObject"
                        @change.prevent="changeValue"
                        :name="field.name"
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
                   @click.prevent="addParameter"
                >+</a>
            </div>
        </div>
        <div class="mb-4">
            <div v-for="parameter in parameters" class="flex items-center mb-2">
                <div class="mr-2"
                     :data-parameter-id="parameter.id"
                >
                    {{ parameter.title }} - {{ parameter.value }}
                </div>
                <div>
                    <svg @click="removeParameter(parameter)"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="1.5"
                         stroke="currentColor"
                         class="cursor-pointer size-6"
                    >
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>
                </div>

            </div>
        </div>
        <ErrorIndexComponent :errors="errors[errorFieldName]"></ErrorIndexComponent>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'InputParametersComponent',
    components: {
        ErrorIndexComponent
    },
    props: {
        data: Object,
        field: Object,
        errors: Object,
        errorFieldName: String,
    },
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
        addParameter() {
            this.parameters.push({
                id: this.parameterOption.parameterObject.id,
                title: this.parameterOption.parameterObject.title,
                value: this.parameterOption.value,
            });
            this.changeParameters();
        },
        removeParameter(parameter) {
            this.parameters = this.parameters.filter(currentParameter => currentParameter !== parameter);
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
