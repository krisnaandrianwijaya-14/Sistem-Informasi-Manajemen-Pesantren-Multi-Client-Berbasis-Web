<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $gender = $this->faker->randomElement(['L', 'P']);
        $firstName = $gender === 'L' ? $this->faker->firstNameMale() : $this->faker->firstNameFemale();
        $lastName = $this->faker->lastName();

        return [
            'client_id' => 1,
            'tenant_id' => 1,
            'nis' => 'SNT-' . $this->faker->unique()->numerify('2026####'),
            'full_name' => $firstName . ' ' . $lastName,
            'gender' => $gender,
            'status' => 'active',
            'qr_token' => Str::upper(Str::random(24)),
            'birth_place' => $this->faker->city(),
            'birth_date' => $this->faker->dateTimeBetween('-18 years', '-11 years')->format('Y-m-d'),
            'class_id' => null,
            'dormitory_name' => $gender === 'L' ? 'Asrama Putra Al-Hikmah' : 'Asrama Putri Al-Hikmah',
            'room_number' => $this->faker->numerify('K-##'),
            'father_name' => $this->faker->name('male'),
            'mother_name' => $this->faker->name('female'),
            'phone_number' => $this->faker->numerify('08##########'),
            'address' => $this->faker->address(),
        ];
    }
}
