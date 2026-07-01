<?php

namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Product Management API',
    version: '1.0.0',
    description: 'RESTful API for managing products. All endpoints require Sanctum token authentication.'
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Token',
    description: 'Use a Sanctum personal access token.'
)]
#[OA\Server(
    url: 'http://localhost',
    description: 'Local development server'
)]
class SwaggerInfo
{
}
