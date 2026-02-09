<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<template>
    <AppLayout>
        <div class="card">
            <h2>Подключить Яндекс</h2>

            <p class="hint">
                Укажите ссылку на Яндекс, пример:
                https://yandex.ru/maps/org/...
            </p>

            <input
                type="text"
                placeholder="https://yandex.ru/maps/org/..."
            />

            <button>Сохранить</button>
        </div>
    </AppLayout>
</template>

<style scoped>
.card {
    background: #0e141b;
    padding: 32px;
    border-radius: 12px;
    max-width: 600px;
}

h2 {
    margin-bottom: 16px;
}

.hint {
    font-size: 14px;
    color: #8b949e;
    margin-bottom: 12px;
}

input {
    width: 100%;
    padding: 10px 14px;
    border-radius: 6px;
    border: none;
    margin-bottom: 16px;
}

button {
    background: #2d7ef7;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    color: white;
    cursor: pointer;
}
</style>
