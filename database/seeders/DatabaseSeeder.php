<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Room;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ================= USERS =================
        User::updateOrCreate(
            ['email' => 'admin@roomfinder.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $owner = User::updateOrCreate(
            ['email' => 'owner@roomfinder.com'],
            [
                'name' => 'Owner1',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'phone' => '012345678',
                'telegram' => '@owner1',
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@roomfinder.com'],
            [
                'name' => 'Student1',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'RoomFinder',
                'slogan' => 'Find a Room. Start Your Journey.',
                'logo' => null,
            ]
        );

        // ================= SCHOOLS =================
        $schools = [
            ['name' => 'RUPP', 'latitude' => 11.5683, 'longitude' => 104.9218],
            ['name' => 'ITC', 'latitude' => 11.5653, 'longitude' => 104.9227],
            ['name' => 'NUM', 'latitude' => 11.5575, 'longitude' => 104.9282],
            ['name' => 'ETEC', 'latitude' => 11.5689, 'longitude' => 104.9285],
            ['name' => 'AUPP', 'latitude' => 11.5686, 'longitude' => 104.9290],
        ];
        foreach ($schools as $s) {
            School::firstOrCreate(['name' => $s['name']], $s);
        }

        // ================= CATEGORIES =================
        $cats = ['Single Room', 'Double Room', 'Studio', 'Apartment'];
        foreach ($cats as $c) {
            Category::firstOrCreate(['name' => $c]);
        }

        // ================= ROOMS =================
        if (Room::count() === 0) {
            for ($i = 1; $i <= 5; $i++) {
                Room::create([
                    'user_id' => $owner->id,
                    'category_id' => 1,
                    'title' => "Room $i near RUPP",
                    'description' => "Nice room number $i with fan and wifi.",
                    'price' => 80 + $i * 10,
                    'size' => '4m x 5m',
                    'water_price' => 1.50,
                    'electric_price' => '$0.25/kWh',
                    'wifi' => $i % 2 === 0,
                    'parking' => $i % 2 !== 0,
                    'room_type' => $i % 2 === 0 ? 'shared' : 'single',
                    'address' => "Street $i, Phnom Penh",
                    'area' => 'Tuol Kork',
                    'latitude' => 11.55 + $i * 0.001,
                    'longitude' => 104.92 + $i * 0.001,
                    'status' => 'available',
                    'approval_status' => 'approved',
                ]);
            }
        }
    }
}