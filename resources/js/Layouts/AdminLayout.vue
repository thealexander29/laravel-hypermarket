<template>
    <section class="w-full p-4 border-b border-gray-100">
        <header>
            Market Admin
        </header>
    </section>
    <section class="flex">
        <aside class="w-1/4 min-h-screen">
            <nav>

            </nav>
        </aside>
        <article class="w-3/4 bg-gray-50">
            <slot/>
        </article>
    </section>
    <section>
        <footer></footer>
    </section>
</template>

<script>
export default {
    name: 'AdminLayout',
}
</script>

<style scoped>

</style>
