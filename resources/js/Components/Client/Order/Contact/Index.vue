<template>
    <div class="mb-4 border-b border-gray-500">
        <div class="mb-2">
            Контактные данные:
        </div>
        <div v-for="contact in order.contacts"
             class="mb-2"
        >
            <div>
                Имя: <strong>{{ contact.name }}</strong>
            </div>
            <div>
                Email: <strong>{{ contact.email }}</strong>
            </div>
            <div>
                Номер телефона: <strong>{{ contact.phone }}</strong>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    name: 'ClientOrderContactIndexComponent',
    props: {
        order: Object,
    }
}
</script>

<style scoped>

</style>
