<template>
    <aside class="sidebar">

        <router-link to="/" class="logo">
            <div class="logo-icon">
                <i class="las la-wave-square"></i>
            </div>

            <div class="logo-text">
                <span>Тестовое</span>
                <span>задание</span>
            </div>
        </router-link>

        <nav class="menu">

            <router-link to="/" class="menu-item" active-class="active">
                <i class="las la-home"></i>
                <span>Главная</span>
            </router-link>

            <router-link to="/settings" class="menu-item" active-class="active">
                <i class="las la-cog"></i>
                <span>Настройки</span>
            </router-link>

            <router-link to="/organisations" class="menu-item" active-class="active">
                <i class="las la-cube"></i>
                <span>Организации</span>
            </router-link>

        </nav>

    </aside>
</template>
