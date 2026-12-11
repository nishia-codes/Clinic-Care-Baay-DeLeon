<?php

namespace App\Services;

class StudentMapper
{
    /**
     * Map validated external student fields to application fields.
     *
     * @param  array{student_id: string, full_name: string, email_address: string, year_level: int|string}  $payload
     * @return array{student_code: string, name: string, email: string, year: int}
     */
    public function map(array $payload): array
    {
        return [
            'student_code' => (string) $payload['student_id'],
            'name' => (string) $payload['full_name'],
            'email' => (string) $payload['email_address'],
            'year' => (int) $payload['year_level'],
        ];
    }
}