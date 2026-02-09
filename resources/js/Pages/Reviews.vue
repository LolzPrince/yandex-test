<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<template>
    <AppLayout>
        <div class="card">
            <h2>Отзывы</h2>

            <div class="empty">
                Пока нет отзывов
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.card {
    background: #0e141b;
    padding: 32px;
    border-radius: 12px;
}

.empty {
    margin-top: 20px;
    color: #8b949e;
}
</style>
