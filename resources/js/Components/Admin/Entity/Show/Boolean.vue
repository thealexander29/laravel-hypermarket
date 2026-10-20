<template>
    {{ value ? 'Да' : 'Нет' }}
</template>

<script>
export default {
    name: 'AdminEntityShowBooleanComponent',
    props: {
        value: Boolean,
    }
}
</script>

<style scoped>

</style>
