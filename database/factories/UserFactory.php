<?php

namespace Database\Factories;

use App\Helpers\Qs;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
/**
* The name of the factory's corresponding model.
*
* @var string
*/
    protected $model = User::class;

/**
* Define the model's default state.
*
* @return array
*/
    public function definition()
    {
        // Create random User Type
        $user_type = Qs::getStaff(['super_admin', 'librarian'])[rand(0,2)];

        // Indian demo names only — Faker's default (en_US) and even its
        // en_IN list contain Western names, so use an explicit list.
        $firstNames = [
            'Aarav', 'Vivaan', 'Ananya', 'Diya', 'Arjun', 'Priya', 'Rahul', 'Sneha',
            'Vikram', 'Kavya', 'Rohit', 'Pooja', 'Ayaan', 'Ishita', 'Kabir', 'Meera',
            'Aditya', 'Naina', 'Karan', 'Simran', 'Dev', 'Riya', 'Manav', 'Tanvi',
            'Yash', 'Ira', 'Nikhil', 'Shreya', 'Varun', 'Anika', 'Sanjay', 'Neha',
            'Harsh', 'Divya', 'Aman', 'Kriti', 'Sahil', 'Ritu', 'Gaurav', 'Nidhi',
            'Mohit', 'Swati', 'Ankit', 'Payal', 'Saurabh', 'Ruchi', 'Deepak', 'Komal',
            'Aakash', 'Sonam', 'Vivek', 'Jyoti', 'Raj', 'Preeti', 'Nitin', 'Ashita',
        ];

        $lastNames = [
            'Sharma', 'Verma', 'Gupta', 'Agrawal', 'Patel', 'Yadav', 'Singh', 'Jain',
            'Mishra', 'Tiwari', 'Bagde', 'Choudhary', 'Dubey', 'Sahu', 'Thakur',
            'Pandey', 'Joshi', 'Mehta', 'Nair', 'Reddy', 'Iyer', 'Kulkarni',
            'Deshmukh', 'Bhatt', 'Trivedi', 'Saxena', 'Agarwal', 'Malhotra',
        ];

        $first = $firstNames[array_rand($firstNames)];
        $last = $lastNames[array_rand($lastNames)];
        $suffix = rand(10, 99);

        return [
            'name' => $first.' '.$last,
            'email' => strtolower($first).'.'.strtolower($last).$suffix.'@example.com',
            'username' => strtolower($first.$last).$suffix,
            'password' => Hash::make($user_type),
            'user_type' => $user_type,
            'code' => strtoupper(Str::random(10)),
            'remember_token' => Str::random(10),
        ];
    }
}
