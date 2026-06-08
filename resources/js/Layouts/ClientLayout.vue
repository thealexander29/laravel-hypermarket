<template>
    <section class="w-full p-4 border-b border-gray-100">
        <header>
            Гипермаркет
        </header>
    </section>
    <section class="flex">
        <slot/>
    </section>
    <section>
        <footer></footer>
    </section>
</template>

<script>
export default {
    name: 'ClientLayout'
}
</script>

<style scoped>

</style>
