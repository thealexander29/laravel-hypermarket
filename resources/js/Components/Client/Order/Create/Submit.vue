<template>
    <a @click.prevent="submitForm"
       href="#"
       class="inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Оформить</a>
</template>

<script>
export default {
    name: 'ClientOrderCreateSubmitComponent',
    props: {
        routes: Object,
    },
    methods: {
        submitForm() {
            this.$emit('submit-form');
        }
    }
}
</script>

<style scoped>

</style>
