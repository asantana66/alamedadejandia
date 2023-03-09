<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name'=>'SuperAdmin']);
        Role::create(['name'=>'Administrador']);
        Role::create(['name'=>'Accionista']);
        Role::create(['name'=>'Propietario']);

        $ImportRoles = [1=>'SuperAdmin','2'=>'Administrador','3'=>'Accionista', 4=>'Propietario'];

        $user_groups = array(
            array(
                "id_user" => 1,
                "id_group" => 1,
            ),
            array(
                "id_user" => 1,
                "id_group" => 2,
            ),
            array(
                "id_user" => 1,
                "id_group" => 3,
            ),
            array(
                "id_user" => 1,
                "id_group" => 4,
            ),
            array(
                "id_user" => 2,
                "id_group" => 2,
            ),
            array(
                "id_user" => 2,
                "id_group" => 3,
            ),
            array(
                "id_user" => 2,
                "id_group" => 4,
            ),
            array(
                "id_user" => 8,
                "id_group" => 3,
            ),
            array(
                "id_user" => 8,
                "id_group" => 4,
            ),
            array(
                "id_user" => 9,
                "id_group" => 3,
            ),
            array(
                "id_user" => 9,
                "id_group" => 4,
            ),
            array(
                "id_user" => 10,
                "id_group" => 3,
            ),
            array(
                "id_user" => 10,
                "id_group" => 4,
            ),
            array(
                "id_user" => 11,
                "id_group" => 3,
            ),
            array(
                "id_user" => 11,
                "id_group" => 4,
            ),
            array(
                "id_user" => 12,
                "id_group" => 3,
            ),
            array(
                "id_user" => 12,
                "id_group" => 4,
            ),
            array(
                "id_user" => 13,
                "id_group" => 3,
            ),
            array(
                "id_user" => 13,
                "id_group" => 4,
            ),
            array(
                "id_user" => 14,
                "id_group" => 3,
            ),
            array(
                "id_user" => 14,
                "id_group" => 4,
            ),
            array(
                "id_user" => 15,
                "id_group" => 3,
            ),
            array(
                "id_user" => 15,
                "id_group" => 4,
            ),
            array(
                "id_user" => 16,
                "id_group" => 3,
            ),
            array(
                "id_user" => 16,
                "id_group" => 4,
            ),
            array(
                "id_user" => 17,
                "id_group" => 3,
            ),
            array(
                "id_user" => 17,
                "id_group" => 4,
            ),
            array(
                "id_user" => 18,
                "id_group" => 3,
            ),
            array(
                "id_user" => 18,
                "id_group" => 4,
            ),
            array(
                "id_user" => 19,
                "id_group" => 3,
            ),
            array(
                "id_user" => 19,
                "id_group" => 4,
            ),
            array(
                "id_user" => 20,
                "id_group" => 3,
            ),
            array(
                "id_user" => 20,
                "id_group" => 4,
            ),
            array(
                "id_user" => 21,
                "id_group" => 3,
            ),
            array(
                "id_user" => 21,
                "id_group" => 4,
            ),
            array(
                "id_user" => 22,
                "id_group" => 3,
            ),
            array(
                "id_user" => 22,
                "id_group" => 4,
            ),
            array(
                "id_user" => 23,
                "id_group" => 3,
            ),
            array(
                "id_user" => 23,
                "id_group" => 4,
            ),
            array(
                "id_user" => 24,
                "id_group" => 3,
            ),
            array(
                "id_user" => 24,
                "id_group" => 4,
            ),
            array(
                "id_user" => 25,
                "id_group" => 3,
            ),
            array(
                "id_user" => 25,
                "id_group" => 4,
            ),
            array(
                "id_user" => 26,
                "id_group" => 3,
            ),
            array(
                "id_user" => 26,
                "id_group" => 4,
            ),
            array(
                "id_user" => 27,
                "id_group" => 3,
            ),
            array(
                "id_user" => 27,
                "id_group" => 4,
            ),
            array(
                "id_user" => 28,
                "id_group" => 3,
            ),
            array(
                "id_user" => 28,
                "id_group" => 4,
            ),
            array(
                "id_user" => 29,
                "id_group" => 3,
            ),
            array(
                "id_user" => 29,
                "id_group" => 4,
            ),
            array(
                "id_user" => 30,
                "id_group" => 3,
            ),
            array(
                "id_user" => 30,
                "id_group" => 4,
            ),
            array(
                "id_user" => 31,
                "id_group" => 3,
            ),
            array(
                "id_user" => 31,
                "id_group" => 4,
            ),
            array(
                "id_user" => 32,
                "id_group" => 3,
            ),
            array(
                "id_user" => 32,
                "id_group" => 4,
            ),
            array(
                "id_user" => 33,
                "id_group" => 3,
            ),
            array(
                "id_user" => 33,
                "id_group" => 4,
            ),
            array(
                "id_user" => 34,
                "id_group" => 3,
            ),
            array(
                "id_user" => 34,
                "id_group" => 4,
            ),
            array(
                "id_user" => 35,
                "id_group" => 3,
            ),
            array(
                "id_user" => 35,
                "id_group" => 4,
            ),
            array(
                "id_user" => 36,
                "id_group" => 3,
            ),
            array(
                "id_user" => 36,
                "id_group" => 4,
            ),
            array(
                "id_user" => 37,
                "id_group" => 3,
            ),
            array(
                "id_user" => 37,
                "id_group" => 4,
            ),
            array(
                "id_user" => 38,
                "id_group" => 3,
            ),
            array(
                "id_user" => 38,
                "id_group" => 4,
            ),
            array(
                "id_user" => 39,
                "id_group" => 3,
            ),
            array(
                "id_user" => 39,
                "id_group" => 4,
            ),
            array(
                "id_user" => 40,
                "id_group" => 3,
            ),
            array(
                "id_user" => 40,
                "id_group" => 4,
            ),
            array(
                "id_user" => 41,
                "id_group" => 3,
            ),
            array(
                "id_user" => 41,
                "id_group" => 4,
            ),
            array(
                "id_user" => 42,
                "id_group" => 3,
            ),
            array(
                "id_user" => 42,
                "id_group" => 4,
            ),
            array(
                "id_user" => 43,
                "id_group" => 3,
            ),
            array(
                "id_user" => 43,
                "id_group" => 4,
            ),
            array(
                "id_user" => 44,
                "id_group" => 3,
            ),
            array(
                "id_user" => 44,
                "id_group" => 4,
            ),
            array(
                "id_user" => 45,
                "id_group" => 3,
            ),
            array(
                "id_user" => 45,
                "id_group" => 4,
            ),
            array(
                "id_user" => 46,
                "id_group" => 3,
            ),
            array(
                "id_user" => 46,
                "id_group" => 4,
            ),
            array(
                "id_user" => 47,
                "id_group" => 3,
            ),
            array(
                "id_user" => 47,
                "id_group" => 4,
            ),
            array(
                "id_user" => 48,
                "id_group" => 3,
            ),
            array(
                "id_user" => 48,
                "id_group" => 4,
            ),
            array(
                "id_user" => 49,
                "id_group" => 3,
            ),
            array(
                "id_user" => 49,
                "id_group" => 4,
            ),
            array(
                "id_user" => 50,
                "id_group" => 3,
            ),
            array(
                "id_user" => 50,
                "id_group" => 4,
            ),
            array(
                "id_user" => 51,
                "id_group" => 3,
            ),
            array(
                "id_user" => 51,
                "id_group" => 4,
            ),
            array(
                "id_user" => 52,
                "id_group" => 3,
            ),
            array(
                "id_user" => 52,
                "id_group" => 4,
            ),
            array(
                "id_user" => 53,
                "id_group" => 3,
            ),
            array(
                "id_user" => 53,
                "id_group" => 4,
            ),
            array(
                "id_user" => 54,
                "id_group" => 3,
            ),
            array(
                "id_user" => 54,
                "id_group" => 4,
            ),
            array(
                "id_user" => 55,
                "id_group" => 3,
            ),
            array(
                "id_user" => 55,
                "id_group" => 4,
            ),
            array(
                "id_user" => 56,
                "id_group" => 3,
            ),
            array(
                "id_user" => 56,
                "id_group" => 4,
            ),
            array(
                "id_user" => 57,
                "id_group" => 3,
            ),
            array(
                "id_user" => 57,
                "id_group" => 4,
            ),
            array(
                "id_user" => 58,
                "id_group" => 3,
            ),
            array(
                "id_user" => 58,
                "id_group" => 4,
            ),
            array(
                "id_user" => 59,
                "id_group" => 3,
            ),
            array(
                "id_user" => 59,
                "id_group" => 4,
            ),
            array(
                "id_user" => 60,
                "id_group" => 3,
            ),
            array(
                "id_user" => 60,
                "id_group" => 4,
            ),
            array(
                "id_user" => 61,
                "id_group" => 3,
            ),
            array(
                "id_user" => 61,
                "id_group" => 4,
            ),
            array(
                "id_user" => 62,
                "id_group" => 3,
            ),
            array(
                "id_user" => 62,
                "id_group" => 4,
            ),
            array(
                "id_user" => 63,
                "id_group" => 3,
            ),
            array(
                "id_user" => 63,
                "id_group" => 4,
            ),
            array(
                "id_user" => 64,
                "id_group" => 3,
            ),
            array(
                "id_user" => 64,
                "id_group" => 4,
            ),
            array(
                "id_user" => 65,
                "id_group" => 3,
            ),
            array(
                "id_user" => 65,
                "id_group" => 4,
            ),
            array(
                "id_user" => 66,
                "id_group" => 3,
            ),
            array(
                "id_user" => 66,
                "id_group" => 4,
            ),
            array(
                "id_user" => 67,
                "id_group" => 3,
            ),
            array(
                "id_user" => 67,
                "id_group" => 4,
            ),
            array(
                "id_user" => 68,
                "id_group" => 3,
            ),
            array(
                "id_user" => 68,
                "id_group" => 4,
            ),
            array(
                "id_user" => 69,
                "id_group" => 3,
            ),
            array(
                "id_user" => 69,
                "id_group" => 4,
            ),
            array(
                "id_user" => 70,
                "id_group" => 3,
            ),
            array(
                "id_user" => 70,
                "id_group" => 4,
            ),
            array(
                "id_user" => 71,
                "id_group" => 3,
            ),
            array(
                "id_user" => 71,
                "id_group" => 4,
            ),
            array(
                "id_user" => 72,
                "id_group" => 3,
            ),
            array(
                "id_user" => 72,
                "id_group" => 4,
            ),
            array(
                "id_user" => 73,
                "id_group" => 3,
            ),
            array(
                "id_user" => 73,
                "id_group" => 4,
            ),
            array(
                "id_user" => 74,
                "id_group" => 3,
            ),
            array(
                "id_user" => 74,
                "id_group" => 4,
            ),
            array(
                "id_user" => 75,
                "id_group" => 3,
            ),
            array(
                "id_user" => 75,
                "id_group" => 4,
            ),
            array(
                "id_user" => 76,
                "id_group" => 3,
            ),
            array(
                "id_user" => 76,
                "id_group" => 4,
            ),
            array(
                "id_user" => 77,
                "id_group" => 3,
            ),
            array(
                "id_user" => 77,
                "id_group" => 4,
            ),
            array(
                "id_user" => 78,
                "id_group" => 3,
            ),
            array(
                "id_user" => 78,
                "id_group" => 4,
            ),
            array(
                "id_user" => 79,
                "id_group" => 3,
            ),
            array(
                "id_user" => 79,
                "id_group" => 4,
            ),
            array(
                "id_user" => 80,
                "id_group" => 3,
            ),
            array(
                "id_user" => 80,
                "id_group" => 4,
            ),
            array(
                "id_user" => 81,
                "id_group" => 3,
            ),
            array(
                "id_user" => 81,
                "id_group" => 4,
            ),
            array(
                "id_user" => 82,
                "id_group" => 3,
            ),
            array(
                "id_user" => 82,
                "id_group" => 4,
            ),
            array(
                "id_user" => 83,
                "id_group" => 3,
            ),
            array(
                "id_user" => 83,
                "id_group" => 4,
            ),
            array(
                "id_user" => 84,
                "id_group" => 3,
            ),
            array(
                "id_user" => 84,
                "id_group" => 4,
            ),
            array(
                "id_user" => 85,
                "id_group" => 3,
            ),
            array(
                "id_user" => 85,
                "id_group" => 4,
            ),
            array(
                "id_user" => 86,
                "id_group" => 3,
            ),
            array(
                "id_user" => 86,
                "id_group" => 4,
            ),
            array(
                "id_user" => 87,
                "id_group" => 3,
            ),
            array(
                "id_user" => 87,
                "id_group" => 4,
            ),
            array(
                "id_user" => 88,
                "id_group" => 3,
            ),
            array(
                "id_user" => 88,
                "id_group" => 4,
            ),
            array(
                "id_user" => 89,
                "id_group" => 3,
            ),
            array(
                "id_user" => 89,
                "id_group" => 4,
            ),
            array(
                "id_user" => 90,
                "id_group" => 3,
            ),
            array(
                "id_user" => 90,
                "id_group" => 4,
            ),
            array(
                "id_user" => 91,
                "id_group" => 3,
            ),
            array(
                "id_user" => 91,
                "id_group" => 4,
            ),
            array(
                "id_user" => 92,
                "id_group" => 3,
            ),
            array(
                "id_user" => 92,
                "id_group" => 4,
            ),
            array(
                "id_user" => 93,
                "id_group" => 3,
            ),
            array(
                "id_user" => 93,
                "id_group" => 4,
            ),
            array(
                "id_user" => 94,
                "id_group" => 3,
            ),
            array(
                "id_user" => 94,
                "id_group" => 4,
            ),
            array(
                "id_user" => 95,
                "id_group" => 3,
            ),
            array(
                "id_user" => 95,
                "id_group" => 4,
            ),
            array(
                "id_user" => 96,
                "id_group" => 3,
            ),
            array(
                "id_user" => 96,
                "id_group" => 4,
            ),
            array(
                "id_user" => 97,
                "id_group" => 3,
            ),
            array(
                "id_user" => 97,
                "id_group" => 4,
            ),
            array(
                "id_user" => 98,
                "id_group" => 3,
            ),
            array(
                "id_user" => 98,
                "id_group" => 4,
            ),
            array(
                "id_user" => 99,
                "id_group" => 3,
            ),
            array(
                "id_user" => 99,
                "id_group" => 4,
            ),
            array(
                "id_user" => 100,
                "id_group" => 3,
            ),
            array(
                "id_user" => 100,
                "id_group" => 4,
            ),
            array(
                "id_user" => 101,
                "id_group" => 3,
            ),
            array(
                "id_user" => 101,
                "id_group" => 4,
            ),
            array(
                "id_user" => 103,
                "id_group" => 3,
            ),
            array(
                "id_user" => 103,
                "id_group" => 4,
            ),
            array(
                "id_user" => 104,
                "id_group" => 3,
            ),
            array(
                "id_user" => 104,
                "id_group" => 4,
            ),
            array(
                "id_user" => 105,
                "id_group" => 3,
            ),
            array(
                "id_user" => 105,
                "id_group" => 4,
            ),
            array(
                "id_user" => 106,
                "id_group" => 3,
            ),
            array(
                "id_user" => 106,
                "id_group" => 4,
            ),
            array(
                "id_user" => 107,
                "id_group" => 3,
            ),
            array(
                "id_user" => 107,
                "id_group" => 4,
            ),
            array(
                "id_user" => 108,
                "id_group" => 3,
            ),
            array(
                "id_user" => 108,
                "id_group" => 4,
            ),
            array(
                "id_user" => 109,
                "id_group" => 3,
            ),
            array(
                "id_user" => 109,
                "id_group" => 4,
            ),
            array(
                "id_user" => 110,
                "id_group" => 3,
            ),
            array(
                "id_user" => 110,
                "id_group" => 4,
            ),
            array(
                "id_user" => 111,
                "id_group" => 3,
            ),
            array(
                "id_user" => 111,
                "id_group" => 4,
            ),
            array(
                "id_user" => 112,
                "id_group" => 3,
            ),
            array(
                "id_user" => 112,
                "id_group" => 4,
            ),
            array(
                "id_user" => 113,
                "id_group" => 3,
            ),
            array(
                "id_user" => 113,
                "id_group" => 4,
            ),
            array(
                "id_user" => 114,
                "id_group" => 3,
            ),
            array(
                "id_user" => 114,
                "id_group" => 4,
            ),
            array(
                "id_user" => 115,
                "id_group" => 3,
            ),
            array(
                "id_user" => 115,
                "id_group" => 4,
            ),
            array(
                "id_user" => 116,
                "id_group" => 3,
            ),
            array(
                "id_user" => 116,
                "id_group" => 4,
            ),
            array(
                "id_user" => 117,
                "id_group" => 3,
            ),
            array(
                "id_user" => 117,
                "id_group" => 4,
            ),
            array(
                "id_user" => 118,
                "id_group" => 3,
            ),
            array(
                "id_user" => 118,
                "id_group" => 4,
            ),
            array(
                "id_user" => 119,
                "id_group" => 3,
            ),
            array(
                "id_user" => 119,
                "id_group" => 4,
            ),
            array(
                "id_user" => 120,
                "id_group" => 3,
            ),
            array(
                "id_user" => 120,
                "id_group" => 4,
            ),
            array(
                "id_user" => 121,
                "id_group" => 3,
            ),
            array(
                "id_user" => 121,
                "id_group" => 4,
            ),
            array(
                "id_user" => 122,
                "id_group" => 3,
            ),
            array(
                "id_user" => 122,
                "id_group" => 4,
            ),
            array(
                "id_user" => 123,
                "id_group" => 3,
            ),
            array(
                "id_user" => 123,
                "id_group" => 4,
            ),
            array(
                "id_user" => 124,
                "id_group" => 3,
            ),
            array(
                "id_user" => 124,
                "id_group" => 4,
            ),
            array(
                "id_user" => 125,
                "id_group" => 3,
            ),
            array(
                "id_user" => 125,
                "id_group" => 4,
            ),
            array(
                "id_user" => 126,
                "id_group" => 3,
            ),
            array(
                "id_user" => 126,
                "id_group" => 4,
            ),
            array(
                "id_user" => 127,
                "id_group" => 3,
            ),
            array(
                "id_user" => 127,
                "id_group" => 4,
            ),
            array(
                "id_user" => 128,
                "id_group" => 3,
            ),
            array(
                "id_user" => 128,
                "id_group" => 4,
            ),
            array(
                "id_user" => 129,
                "id_group" => 3,
            ),
            array(
                "id_user" => 129,
                "id_group" => 4,
            ),
            array(
                "id_user" => 131,
                "id_group" => 4,
            ),
            array(
                "id_user" => 132,
                "id_group" => 4,
            ),
            array(
                "id_user" => 133,
                "id_group" => 4,
            ),
            array(
                "id_user" => 134,
                "id_group" => 4,
            ),
            array(
                "id_user" => 135,
                "id_group" => 4,
            ),
            array(
                "id_user" => 136,
                "id_group" => 4,
            ),
            array(
                "id_user" => 137,
                "id_group" => 4,
            ),
            array(
                "id_user" => 138,
                "id_group" => 4,
            ),
            array(
                "id_user" => 139,
                "id_group" => 4,
            ),
            array(
                "id_user" => 140,
                "id_group" => 4,
            ),
            array(
                "id_user" => 141,
                "id_group" => 4,
            ),
            array(
                "id_user" => 142,
                "id_group" => 4,
            ),
            array(
                "id_user" => 143,
                "id_group" => 4,
            ),
            array(
                "id_user" => 144,
                "id_group" => 4,
            ),
            array(
                "id_user" => 145,
                "id_group" => 4,
            ),
            array(
                "id_user" => 146,
                "id_group" => 4,
            ),
            array(
                "id_user" => 147,
                "id_group" => 4,
            ),
            array(
                "id_user" => 148,
                "id_group" => 4,
            ),
            array(
                "id_user" => 149,
                "id_group" => 4,
            ),
            array(
                "id_user" => 150,
                "id_group" => 4,
            ),
            array(
                "id_user" => 151,
                "id_group" => 4,
            ),
            array(
                "id_user" => 152,
                "id_group" => 4,
            ),
            array(
                "id_user" => 153,
                "id_group" => 4,
            ),
            array(
                "id_user" => 154,
                "id_group" => 4,
            ),
            array(
                "id_user" => 155,
                "id_group" => 4,
            ),
            array(
                "id_user" => 156,
                "id_group" => 4,
            ),
            array(
                "id_user" => 157,
                "id_group" => 4,
            ),
            array(
                "id_user" => 158,
                "id_group" => 4,
            ),
            array(
                "id_user" => 159,
                "id_group" => 4,
            ),
            array(
                "id_user" => 160,
                "id_group" => 4,
            ),
            array(
                "id_user" => 161,
                "id_group" => 4,
            ),
            array(
                "id_user" => 164,
                "id_group" => 4,
            ),
        );
        
        foreach($user_groups as $user_group) {
            $user = User::find($user_group['id_user']);
            if($user)
                $user->assignRole($ImportRoles[$user_group['id_group']]);
        }
    }
}
