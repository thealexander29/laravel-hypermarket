<template>
    <div class="p-4">
        <div class="mb-4">Контактные данные</div>
        <div v-for="contact in contacts" class="mb-2">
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
    name: 'AdminContactIndexComponent',
    props: {
        contacts: Array,
    }
}
</script>

<style scoped>

</style>
