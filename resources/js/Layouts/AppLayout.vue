<script setup>
import Sidebar from '@/Components/Sidebar.vue'
import Topbar from '@/Components/Topbar.vue'
</script>

<template>
    <div class="app">
        <Sidebar />

        <div class="main">
            <Topbar />
            <div class="content">
                <slot />
            </div>
        </div>
    </div>
</template>

<style scoped>
.app {
    display: flex;
    min-height: 100vh;
    background: #0b0f14;
    color: #fff;
}

.main {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.content {
    padding: 32px;
    flex: 1;
}
</style>
