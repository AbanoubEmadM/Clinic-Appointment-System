<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Clinic Appointment System API',
    description: 'REST API for managing clinic appointments, visits, invoices, payments, and reviews. Authenticated endpoints require a Laravel Sanctum Bearer token.',
    contact: new OA\Contact(name: 'Clinic API Support')
)]
#[OA\Server(url: '/api/v1', description: 'API v1')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    description: 'Laravel Sanctum personal access token. Send as: Authorization: Bearer {token}',
    scheme: 'bearer',
    bearerFormat: 'Token'
)]
#[OA\Tag(name: 'Authentication', description: 'User registration, login, and logout')]
#[OA\Tag(name: 'Admin', description: 'Admin-only management endpoints')]
#[OA\Tag(name: 'Patients', description: 'Patient profile management')]
#[OA\Tag(name: 'Doctors', description: 'Doctor profile management')]
#[OA\Tag(name: 'Receptionists', description: 'Receptionist profile management')]
#[OA\Tag(name: 'Appointments', description: 'Appointment scheduling and lifecycle')]
#[OA\Tag(name: 'Visits', description: 'Clinical visits and examination records')]
#[OA\Tag(name: 'Prescriptions', description: 'Prescription records associated with visits')]
#[OA\Tag(name: 'Payments', description: 'Payment recording and history')]
#[OA\Tag(name: 'Invoices', description: 'Invoice listing and details')]
#[OA\Tag(name: 'Reviews', description: 'Doctor reviews and ratings')]
class OpenApiSpec
{
}
