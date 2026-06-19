<template>

    <div class="card">
        <h2 class="info__title">Сервис парсинга отзывов Яндекс</h2>

        <div>
            SPA-приложение для сбора отзывов организаций из Яндекс Карт<br>
            Реализовано на Laravel 10 + Vue 3<br>
            Поддерживает асинхронный парсинг через очереди, обновление статусов в реальном времени через WebSocket и просмотр истории отзывов<br>
            Swagger-документация API (<a target="_blank" href="/api/documentation">открыть</a>)<br>
            Покрыты тестами основные API-сценарии
        </div>
    </div>

    <div class="card">
        <h2 class="info__title">Архитектура проекта</h2>

        <div>
            Backend реализован как REST API на Laravel<br>
            Авторизация через Laravel Sanctum<br>
            Бизнес-логика вынесена в Helper-классы<br>
            Парсинг выполняется в Queue Job и не блокирует интерфейс пользователя<br>
            Изменение статусов организаций передаётся через Laravel Reverb WebSocket<br>
            Frontend реализован как SPA на Vue 3 Composition API
        </div>
    </div>

    <div class="card">
        <h2 class="info__title">Как работает парсинг</h2>

        <div>
            1) Пользователь добавляет организацию и ссылку на Яндекс Карты<br>
            2) Организация ставится в очередь на обработку<br>
            3) Queue Job запускает Playwright-парсер<br>
            4) Парсер собирает рейтинг, количество оценок и отзывы<br>
            5) Данные сохраняются в MySQL<br>
            6) Статус выполнения отправляется клиентам через WebSocket<br>
            7) Пользователь видит результат без перезагрузки страницы
        </div>
    </div>

    <div class="card">
        <h2 class="info__title">Реализованный функционал</h2>

        <div>
            Авторизация и регистрация пользователей<br>
            Работа с организациями<br>
            Асинхронный парсинг отзывов<br>
            Хранение истории отзывов<br>
            Пагинация отзывов и организаций<br>
            WebSocket-обновление статусов парсинга<br>
            Swagger API документация<br>
            Feature-тестирование контроллеров
        </div>
    </div>

    <div class="card">
        <h2 class="info__title">Используемые технологии</h2>

        <div>
            Laravel 10, Sanctum, Reverb, Queue, L5-Swagger<br>
            Vue 3 Composition API, Vue Router, Axios, Laravel Echo, Pusher JS, Lodash<br>
            Playwright для парсинга страниц Яндекс Карт<br>
            MySQL для хранения данных
        </div>
    </div>

</template>
