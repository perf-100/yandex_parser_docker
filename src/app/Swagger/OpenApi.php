<?php

namespace App\Swagger;

/**
 * @OA\Info(
 *     title="YandexParser API",
 *     version="1.0.0",
 *     description="API парсинга отзывов с яндекса"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token"
 * )
 * 
 * @OA\OpenApi(
 *     security={{"sanctum":{}}}
 * )
 */
class OpenApi
{

}