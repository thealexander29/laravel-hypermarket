<template>
    <div>
        <h3 class="text-lg mb-2">Характеристики</h3>
        <div>
            <div v-for="parameter in product.parameters" class="flex items-center">
                <div class="mr-2">
                    <span>{{ parameter.title }}:
                        <span v-if="parameter.label === parameterTypes.color"
                              v-for="value in parameter.values"
                              class="mr-1 border border-gray-400"
                              :style="`background: ${value};
                                    display: inline-block;
                                    width: 32px;
                                    height: 16px;
                              `"
                        ></span>
                        <span v-else
                              v-for="value in parameter.values"
                              class="mr-1"
                        >{{ value }} </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientProductParametersComponent',
    props: {
        product: Object,
    },
    data() {
        return {
            parameterTypes: {
                color: 'color',
            }
        }
    }
}
</script>

<style scoped>

</style>
