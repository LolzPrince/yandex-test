<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import ApplicationLogo from "@/Components/ApplicationLogo.vue";

const page = usePage()
</script>

<template>
    <aside class="sidebar">
        <div class="logo">
            <ApplicationLogo />
        </div>

        <div class="account">Название аккаунта</div>

        <div>
            Отзывы
        </div>
        <nav>
            <Link href="/reviews"
                  :class="{ active: page.url.startsWith('/reviews') }">
                Отзывы
            </Link>

            <Link href="/platforms"
                  :class="{ active: page.url.startsWith('/platforms') }">
                Настройки
            </Link>
        </nav>
    </aside>
</template>

<style scoped>
.sidebar {
    width: 260px;
    background: #f4f6f8;
    color: #333;
    padding: 24px;
    display: flex;
    flex-direction: column;
}

.logo {
    display: flex;
    align-items: center;
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 30px;
}

.icon {
    width: 14px;
    height: 14px;
    background: #2d7ef7;
    margin-right: 8px;
    border-radius: 3px;
}

.account {
    font-size: 14px;
    margin-bottom: 20px;
    color: #777;
}

nav a {
    display: block;
    padding: 10px 12px;
    border-radius: 8px;
    color: #333;
    text-decoration: none;
    margin-bottom: 6px;
}

nav a.active {
    background: #e6edf5;
}
</style>
