<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'LIS REST API',
    description: 'REST API for Laboratory Information System. Provides patient lookup, test request creation, and result retrieval for authorized third-party integrations.',
    contact: new OA\Contact(email: 'support@lis.local'),
)]
#[OA\Server(url: 'http://localhost', description: 'Local server')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum',
    description: 'Enter your Bearer token obtained from POST /api/auth/token.'
)]
class SwaggerDefinitions
{
}

#[OA\Schema(schema: 'Patient')]
class PatientSchema
{
    #[OA\Property(property: 'id', type: 'integer', example: 1)]
    public int $id;

    #[OA\Property(property: 'uhid', type: 'string', example: 'UHID000001')]
    public string $uhid;

    #[OA\Property(property: 'title', type: 'string', nullable: true, example: 'Mr.')]
    public ?string $title;

    #[OA\Property(property: 'first_name', type: 'string', nullable: true, example: 'Ram')]
    public ?string $first_name;

    #[OA\Property(property: 'last_name', type: 'string', nullable: true, example: 'Sharma')]
    public ?string $last_name;

    #[OA\Property(property: 'name', type: 'string', example: 'Ram Sharma')]
    public string $name;

    #[OA\Property(property: 'age', type: 'string', example: '30')]
    public string $age;

    #[OA\Property(property: 'gender', type: 'string', enum: ['M', 'F', 'O'], example: 'M')]
    public string $gender;

    #[OA\Property(property: 'phone', type: 'string', nullable: true, example: '9841234567')]
    public ?string $phone;

    #[OA\Property(property: 'email', type: 'string', nullable: true, example: 'ram@example.com')]
    public ?string $email;

    #[OA\Property(property: 'address', type: 'string', nullable: true, example: 'Kathmandu')]
    public ?string $address;

    #[OA\Property(property: 'country', type: 'string', example: 'NEPAL')]
    public string $country;

    #[OA\Property(property: 'district', type: 'string', nullable: true, example: 'Kathmandu')]
    public ?string $district;

    #[OA\Property(property: 'dob_ad', type: 'string', nullable: true, example: '1994-01-15')]
    public ?string $dob_ad;

    #[OA\Property(property: 'created_at', type: 'string', example: '2026-07-08T00:00:00.000000Z')]
    public string $created_at;
}

#[OA\Schema(schema: 'LabOrder')]
class LabOrderSchema
{
    #[OA\Property(property: 'id', type: 'integer', example: 1)]
    public int $id;

    #[OA\Property(property: 'lab_no', type: 'string', example: 'L2600001')]
    public string $lab_no;

    #[OA\Property(property: 'patient', ref: '#/components/schemas/Patient')]
    public object $patient;

    #[OA\Property(property: 'bill_no', type: 'string', nullable: true)]
    public ?string $bill_no;

    #[OA\Property(property: 'referred_by', type: 'string', nullable: true, example: 'Dr. Sharma')]
    public ?string $referred_by;

    #[OA\Property(property: 'patient_type', type: 'string', example: 'OP')]
    public string $patient_type;

    #[OA\Property(property: 'samples', type: 'array', items: new OA\Items(ref: '#/components/schemas/Sample'))]
    public array $samples;
}

#[OA\Schema(schema: 'Sample')]
class SampleSchema
{
    #[OA\Property(property: 'id', type: 'integer', example: 1)]
    public int $id;

    #[OA\Property(property: 'test', properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'CBC'),
        new OA\Property(property: 'unit', type: 'string', nullable: true, example: 'mg/dL'),
    ], type: 'object')]
    public object $test;

    #[OA\Property(property: 'specimen_type', type: 'string', nullable: true, example: 'Blood')]
    public ?string $specimen_type;

    #[OA\Property(property: 'status', type: 'string', example: 'Collected')]
    public string $status;

    #[OA\Property(property: 'findings', type: 'array', items: new OA\Items(ref: '#/components/schemas/Finding'))]
    public array $findings;
}

#[OA\Schema(schema: 'Finding')]
class FindingSchema
{
    #[OA\Property(property: 'id', type: 'integer', example: 1)]
    public int $id;

    #[OA\Property(property: 'parameter', properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Hemoglobin'),
        new OA\Property(property: 'unit', type: 'string', nullable: true, example: 'g/dL'),
        new OA\Property(property: 'reference_range', type: 'string', nullable: true, example: '13.0-17.0'),
    ], type: 'object')]
    public object $parameter;

    #[OA\Property(property: 'result_value', type: 'string', nullable: true, example: '14.5')]
    public ?string $result_value;

    #[OA\Property(property: 'flag', type: 'string', example: 'Normal')]
    public string $flag;

    #[OA\Property(property: 'entered_by', type: 'string', nullable: true, example: 'Lab Tech')]
    public ?string $entered_by;

    #[OA\Property(property: 'entered_at', type: 'string', nullable: true, example: '2026-07-08T10:30:00.000000Z')]
    public ?string $entered_at;
}
