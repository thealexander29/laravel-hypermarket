<template>
    <div>
        <input type="number"
               value="1"
        >
        <a href="#"
           class="inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white"
        >Купить</a>
    </div>
</template>

<script>
export default {
    name: 'ClientProductAddToCartComponent',
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
