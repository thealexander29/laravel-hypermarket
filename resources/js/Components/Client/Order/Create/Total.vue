<template>
    <div class="text-right mb-4">
        Итого: {{ this.$page.props.auth.user.carts_total_sum }}
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreateTotalComponent'
}
</script>

<style scoped>

</style>
