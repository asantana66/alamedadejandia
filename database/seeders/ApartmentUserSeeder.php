<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\ApartmentUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ApartmentUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = array(
            array(
                "user_id" => 8,
                "apartment_id" => 824,
                "share" => 100.000,
            ),
            array(
                "user_id" => 8,
                "apartment_id" => 826,
                "share" => 100.000,
            ),
            array(
                "user_id" => 8,
                "apartment_id" => 828,
                "share" => 100.000,
            ),
            array(
                "user_id" => 9,
                "apartment_id" => 702,
                "share" => 50.000,
            ),
            array(
                "user_id" => 9,
                "apartment_id" => 704,
                "share" => 50.000,
            ),
            array(
                "user_id" => 9,
                "apartment_id" => 706,
                "share" => 50.000,
            ),
            array(
                "user_id" => 9,
                "apartment_id" => 803,
                "share" => 50.000,
            ),
            array(
                "user_id" => 10,
                "apartment_id" => 822,
                "share" => 50.000,
            ),
            array(
                "user_id" => 11,
                "apartment_id" => 822,
                "share" => 50.000,
            ),
            array(
                "user_id" => 12,
                "apartment_id" => 412,
                "share" => 100.000,
            ),
            array(
                "user_id" => 13,
                "apartment_id" => 907,
                "share" => 100.000,
            ),
            array(
                "user_id" => 14,
                "apartment_id" => 312,
                "share" => 100.000,
            ),
            array(
                "user_id" => 14,
                "apartment_id" => 812,
                "share" => 100.000,
            ),
            array(
                "user_id" => 15,
                "apartment_id" => 503,
                "share" => 100.000,
            ),
            array(
                "user_id" => 16,
                "apartment_id" => 523,
                "share" => 100.000,
            ),
            array(
                "user_id" => 17,
                "apartment_id" => 211,
                "share" => 100.000,
            ),
            array(
                "user_id" => 18,
                "apartment_id" => 404,
                "share" => 100.000,
            ),
            array(
                "user_id" => 18,
                "apartment_id" => 406,
                "share" => 100.000,
            ),
            array(
                "user_id" => 19,
                "apartment_id" => 109,
                "share" => 100.000,
            ),
            array(
                "user_id" => 19,
                "apartment_id" => 111,
                "share" => 100.000,
            ),
            array(
                "user_id" => 19,
                "apartment_id" => 113,
                "share" => 100.000,
            ),
            array(
                "user_id" => 20,
                "apartment_id" => 402,
                "share" => 50.000,
            ),
            array(
                "user_id" => 21,
                "apartment_id" => 402,
                "share" => 50.000,
            ),
            array(
                "user_id" => 22,
                "apartment_id" => 514,
                "share" => 100.000,
            ),
            array(
                "user_id" => 22,
                "apartment_id" => 516,
                "share" => 100.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 702,
                "share" => 20.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 704,
                "share" => 20.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 706,
                "share" => 20.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 803,
                "share" => 20.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 911,
                "share" => 100.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 913,
                "share" => 100.000,
            ),
            array(
                "user_id" => 23,
                "apartment_id" => 922,
                "share" => 100.000,
            ),
            array(
                "user_id" => 24,
                "apartment_id" => 702,
                "share" => 10.000,
            ),
            array(
                "user_id" => 24,
                "apartment_id" => 704,
                "share" => 10.000,
            ),
            array(
                "user_id" => 24,
                "apartment_id" => 706,
                "share" => 10.000,
            ),
            array(
                "user_id" => 24,
                "apartment_id" => 803,
                "share" => 10.000,
            ),
            array(
                "user_id" => 25,
                "apartment_id" => 702,
                "share" => 5.000,
            ),
            array(
                "user_id" => 25,
                "apartment_id" => 704,
                "share" => 5.000,
            ),
            array(
                "user_id" => 25,
                "apartment_id" => 706,
                "share" => 5.000,
            ),
            array(
                "user_id" => 25,
                "apartment_id" => 803,
                "share" => 5.000,
            ),
            array(
                "user_id" => 26,
                "apartment_id" => 702,
                "share" => 5.000,
            ),
            array(
                "user_id" => 26,
                "apartment_id" => 704,
                "share" => 5.000,
            ),
            array(
                "user_id" => 26,
                "apartment_id" => 706,
                "share" => 5.000,
            ),
            array(
                "user_id" => 26,
                "apartment_id" => 803,
                "share" => 5.000,
            ),
            array(
                "user_id" => 27,
                "apartment_id" => 702,
                "share" => 10.000,
            ),
            array(
                "user_id" => 27,
                "apartment_id" => 704,
                "share" => 10.000,
            ),
            array(
                "user_id" => 27,
                "apartment_id" => 706,
                "share" => 10.000,
            ),
            array(
                "user_id" => 27,
                "apartment_id" => 803,
                "share" => 10.000,
            ),
            array(
                "user_id" => 28,
                "apartment_id" => 727,
                "share" => 100.000,
            ),
            array(
                "user_id" => 28,
                "apartment_id" => 741,
                "share" => 100.000,
            ),
            array(
                "user_id" => 29,
                "apartment_id" => 909,
                "share" => 100.000,
            ),
            array(
                "user_id" => 30,
                "apartment_id" => 725,
                "share" => 100.000,
            ),
            array(
                "user_id" => 31,
                "apartment_id" => 623,
                "share" => 50.000,
            ),
            array(
                "user_id" => 32,
                "apartment_id" => 623,
                "share" => 50.000,
            ),
            array(
                "user_id" => 33,
                "apartment_id" => 935,
                "share" => 50.000,
            ),
            array(
                "user_id" => 34,
                "apartment_id" => 935,
                "share" => 50.000,
            ),
            array(
                "user_id" => 35,
                "apartment_id" => 731,
                "share" => 100.000,
            ),
            array(
                "user_id" => 36,
                "apartment_id" => 314,
                "share" => 50.000,
            ),
            array(
                "user_id" => 37,
                "apartment_id" => 314,
                "share" => 25.000,
            ),
            array(
                "user_id" => 38,
                "apartment_id" => 314,
                "share" => 25.000,
            ),
            array(
                "user_id" => 39,
                "apartment_id" => 103,
                "share" => 100.000,
            ),
            array(
                "user_id" => 39,
                "apartment_id" => 105,
                "share" => 100.000,
            ),
            array(
                "user_id" => 39,
                "apartment_id" => 107,
                "share" => 100.000,
            ),
            array(
                "user_id" => 40,
                "apartment_id" => 923,
                "share" => 100.000,
            ),
            array(
                "user_id" => 41,
                "apartment_id" => 927,
                "share" => 100.000,
            ),
            array(
                "user_id" => 42,
                "apartment_id" => 827,
                "share" => 100.000,
            ),
            array(
                "user_id" => 43,
                "apartment_id" => 302,
                "share" => 100.000,
            ),
            array(
                "user_id" => 43,
                "apartment_id" => 304,
                "share" => 100.000,
            ),
            array(
                "user_id" => 43,
                "apartment_id" => 938,
                "share" => 100.000,
            ),
            array(
                "user_id" => 44,
                "apartment_id" => 117,
                "share" => 50.000,
            ),
            array(
                "user_id" => 45,
                "apartment_id" => 117,
                "share" => 50.000,
            ),
            array(
                "user_id" => 46,
                "apartment_id" => 213,
                "share" => 100.000,
            ),
            array(
                "user_id" => 47,
                "apartment_id" => 309,
                "share" => 100.000,
            ),
            array(
                "user_id" => 48,
                "apartment_id" => 917,
                "share" => 100.000,
            ),
            array(
                "user_id" => 49,
                "apartment_id" => 221,
                "share" => 100.000,
            ),
            array(
                "user_id" => 50,
                "apartment_id" => 915,
                "share" => 100.000,
            ),
            array(
                "user_id" => 51,
                "apartment_id" => 928,
                "share" => 100.000,
            ),
            array(
                "user_id" => 52,
                "apartment_id" => 217,
                "share" => 100.000,
            ),
            array(
                "user_id" => 52,
                "apartment_id" => 313,
                "share" => 100.000,
            ),
            array(
                "user_id" => 52,
                "apartment_id" => 315,
                "share" => 100.000,
            ),
            array(
                "user_id" => 52,
                "apartment_id" => 940,
                "share" => 100.000,
            ),
            array(
                "user_id" => 53,
                "apartment_id" => 307,
                "share" => 100.000,
            ),
            array(
                "user_id" => 54,
                "apartment_id" => 507,
                "share" => 100.000,
            ),
            array(
                "user_id" => 54,
                "apartment_id" => 509,
                "share" => 100.000,
            ),
            array(
                "user_id" => 55,
                "apartment_id" => 409,
                "share" => 50.000,
            ),
            array(
                "user_id" => 55,
                "apartment_id" => 411,
                "share" => 50.000,
            ),
            array(
                "user_id" => 55,
                "apartment_id" => 413,
                "share" => 50.000,
            ),
            array(
                "user_id" => 55,
                "apartment_id" => 415,
                "share" => 50.000,
            ),
            array(
                "user_id" => 56,
                "apartment_id" => 409,
                "share" => 50.000,
            ),
            array(
                "user_id" => 56,
                "apartment_id" => 411,
                "share" => 50.000,
            ),
            array(
                "user_id" => 56,
                "apartment_id" => 413,
                "share" => 50.000,
            ),
            array(
                "user_id" => 56,
                "apartment_id" => 415,
                "share" => 50.000,
            ),
            array(
                "user_id" => 57,
                "apartment_id" => 621,
                "share" => 100.000,
            ),
            array(
                "user_id" => 58,
                "apartment_id" => 942,
                "share" => 100.000,
            ),
            array(
                "user_id" => 58,
                "apartment_id" => 944,
                "share" => 100.000,
            ),
            array(
                "user_id" => 58,
                "apartment_id" => 946,
                "share" => 100.000,
            ),
            array(
                "user_id" => 58,
                "apartment_id" => 948,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 408,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 410,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 708,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 710,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 712,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 714,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 716,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 718,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 720,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 722,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 724,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 726,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 728,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 730,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 732,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 734,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 736,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 738,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 740,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 742,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 744,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 746,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 823,
                "share" => 100.000,
            ),
            array(
                "user_id" => 59,
                "apartment_id" => 825,
                "share" => 100.000,
            ),
            array(
                "user_id" => 60,
                "apartment_id" => 102,
                "share" => 100.000,
            ),
            array(
                "user_id" => 60,
                "apartment_id" => 209,
                "share" => 50.000,
            ),
            array(
                "user_id" => 61,
                "apartment_id" => 112,
                "share" => 100.000,
            ),
            array(
                "user_id" => 61,
                "apartment_id" => 114,
                "share" => 100.000,
            ),
            array(
                "user_id" => 61,
                "apartment_id" => 116,
                "share" => 100.000,
            ),
            array(
                "user_id" => 61,
                "apartment_id" => 123,
                "share" => 100.000,
            ),
            array(
                "user_id" => 62,
                "apartment_id" => 930,
                "share" => 100.000,
            ),
            array(
                "user_id" => 62,
                "apartment_id" => 932,
                "share" => 100.000,
            ),
            array(
                "user_id" => 62,
                "apartment_id" => 934,
                "share" => 100.000,
            ),
            array(
                "user_id" => 62,
                "apartment_id" => 936,
                "share" => 100.000,
            ),
            array(
                "user_id" => 63,
                "apartment_id" => 417,
                "share" => 100.000,
            ),
            array(
                "user_id" => 63,
                "apartment_id" => 419,
                "share" => 100.000,
            ),
            array(
                "user_id" => 63,
                "apartment_id" => 421,
                "share" => 100.000,
            ),
            array(
                "user_id" => 63,
                "apartment_id" => 423,
                "share" => 100.000,
            ),
            array(
                "user_id" => 63,
                "apartment_id" => 425,
                "share" => 100.000,
            ),
            array(
                "user_id" => 63,
                "apartment_id" => 427,
                "share" => 100.000,
            ),
            array(
                "user_id" => 64,
                "apartment_id" => 316,
                "share" => 50.000,
            ),
            array(
                "user_id" => 65,
                "apartment_id" => 316,
                "share" => 50.000,
            ),
            array(
                "user_id" => 66,
                "apartment_id" => 308,
                "share" => 100.000,
            ),
            array(
                "user_id" => 67,
                "apartment_id" => 929,
                "share" => 100.000,
            ),
            array(
                "user_id" => 68,
                "apartment_id" => 933,
                "share" => 100.000,
            ),
            array(
                "user_id" => 69,
                "apartment_id" => 713,
                "share" => 100.000,
            ),
            array(
                "user_id" => 70,
                "apartment_id" => 625,
                "share" => 100.000,
            ),
            array(
                "user_id" => 70,
                "apartment_id" => 627,
                "share" => 100.000,
            ),
            array(
                "user_id" => 71,
                "apartment_id" => 926,
                "share" => 100.000,
            ),
            array(
                "user_id" => 72,
                "apartment_id" => 401,
                "share" => 100.000,
            ),
            array(
                "user_id" => 73,
                "apartment_id" => 834,
                "share" => 100.000,
            ),
            array(
                "user_id" => 74,
                "apartment_id" => 830,
                "share" => 50.000,
            ),
            array(
                "user_id" => 75,
                "apartment_id" => 830,
                "share" => 25.000,
            ),
            array(
                "user_id" => 76,
                "apartment_id" => 830,
                "share" => 25.000,
            ),
            array(
                "user_id" => 77,
                "apartment_id" => 807,
                "share" => 100.000,
            ),
            array(
                "user_id" => 78,
                "apartment_id" => 403,
                "share" => 100.000,
            ),
            array(
                "user_id" => 78,
                "apartment_id" => 405,
                "share" => 100.000,
            ),
            array(
                "user_id" => 78,
                "apartment_id" => 407,
                "share" => 100.000,
            ),
            array(
                "user_id" => 79,
                "apartment_id" => 811,
                "share" => 100.000,
            ),
            array(
                "user_id" => 79,
                "apartment_id" => 925,
                "share" => 100.000,
            ),
            array(
                "user_id" => 80,
                "apartment_id" => 715,
                "share" => 100.000,
            ),
            array(
                "user_id" => 81,
                "apartment_id" => 527,
                "share" => 100.000,
            ),
            array(
                "user_id" => 82,
                "apartment_id" => 115,
                "share" => 100.000,
            ),
            array(
                "user_id" => 83,
                "apartment_id" => 831,
                "share" => 100.000,
            ),
            array(
                "user_id" => 84,
                "apartment_id" => 910,
                "share" => 100.000,
            ),
            array(
                "user_id" => 84,
                "apartment_id" => 914,
                "share" => 6.250,
            ),
            array(
                "user_id" => 85,
                "apartment_id" => 219,
                "share" => 100.000,
            ),
            array(
                "user_id" => 85,
                "apartment_id" => 914,
                "share" => 6.250,
            ),
            array(
                "user_id" => 86,
                "apartment_id" => 912,
                "share" => 100.000,
            ),
            array(
                "user_id" => 86,
                "apartment_id" => 914,
                "share" => 6.250,
            ),
            array(
                "user_id" => 86,
                "apartment_id" => 916,
                "share" => 100.000,
            ),
            array(
                "user_id" => 86,
                "apartment_id" => 920,
                "share" => 100.000,
            ),
            array(
                "user_id" => 86,
                "apartment_id" => 924,
                "share" => 100.000,
            ),
            array(
                "user_id" => 87,
                "apartment_id" => 223,
                "share" => 100.000,
            ),
            array(
                "user_id" => 87,
                "apartment_id" => 914,
                "share" => 6.250,
            ),
            array(
                "user_id" => 88,
                "apartment_id" => 717,
                "share" => 100.000,
            ),
            array(
                "user_id" => 88,
                "apartment_id" => 719,
                "share" => 100.000,
            ),
            array(
                "user_id" => 88,
                "apartment_id" => 721,
                "share" => 100.000,
            ),
            array(
                "user_id" => 88,
                "apartment_id" => 723,
                "share" => 100.000,
            ),
            array(
                "user_id" => 89,
                "apartment_id" => 711,
                "share" => 100.000,
            ),
            array(
                "user_id" => 90,
                "apartment_id" => 321,
                "share" => 100.000,
            ),
            array(
                "user_id" => 91,
                "apartment_id" => 319,
                "share" => 100.000,
            ),
            array(
                "user_id" => 91,
                "apartment_id" => 323,
                "share" => 100.000,
            ),
            array(
                "user_id" => 92,
                "apartment_id" => 504,
                "share" => 100.000,
            ),
            array(
                "user_id" => 93,
                "apartment_id" => 748,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 212,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 214,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 525,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 602,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 604,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 606,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 608,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 804,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 806,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 808,
                "share" => 100.000,
            ),
            array(
                "user_id" => 94,
                "apartment_id" => 810,
                "share" => 100.000,
            ),
            array(
                "user_id" => 95,
                "apartment_id" => 733,
                "share" => 100.000,
            ),
            array(
                "user_id" => 96,
                "apartment_id" => 505,
                "share" => 50.000,
            ),
            array(
                "user_id" => 97,
                "apartment_id" => 505,
                "share" => 50.000,
            ),
            array(
                "user_id" => 98,
                "apartment_id" => 832,
                "share" => 100.000,
            ),
            array(
                "user_id" => 99,
                "apartment_id" => 836,
                "share" => 100.000,
            ),
            array(
                "user_id" => 99,
                "apartment_id" => 838,
                "share" => 100.000,
            ),
            array(
                "user_id" => 99,
                "apartment_id" => 840,
                "share" => 100.000,
            ),
            array(
                "user_id" => 99,
                "apartment_id" => 842,
                "share" => 100.000,
            ),
            array(
                "user_id" => 99,
                "apartment_id" => 844,
                "share" => 100.000,
            ),
            array(
                "user_id" => 99,
                "apartment_id" => 846,
                "share" => 100.000,
            ),
            array(
                "user_id" => 100,
                "apartment_id" => 207,
                "share" => 100.000,
            ),
            array(
                "user_id" => 100,
                "apartment_id" => 209,
                "share" => 16.670,
            ),
            array(
                "user_id" => 101,
                "apartment_id" => 209,
                "share" => 16.660,
            ),
            array(
                "user_id" => 101,
                "apartment_id" => 904,
                "share" => 100.000,
            ),
            array(
                "user_id" => 102,
                "apartment_id" => 209,
                "share" => 16.670,
            ),
            array(
                "user_id" => 103,
                "apartment_id" => 501,
                "share" => 50.000,
            ),
            array(
                "user_id" => 103,
                "apartment_id" => 829,
                "share" => 50.000,
            ),
            array(
                "user_id" => 104,
                "apartment_id" => 501,
                "share" => 50.000,
            ),
            array(
                "user_id" => 104,
                "apartment_id" => 829,
                "share" => 50.000,
            ),
            array(
                "user_id" => 105,
                "apartment_id" => 210,
                "share" => 100.000,
            ),
            array(
                "user_id" => 105,
                "apartment_id" => 515,
                "share" => 100.000,
            ),
            array(
                "user_id" => 105,
                "apartment_id" => 841,
                "share" => 100.000,
            ),
            array(
                "user_id" => 106,
                "apartment_id" => 605,
                "share" => 100.000,
            ),
            array(
                "user_id" => 106,
                "apartment_id" => 607,
                "share" => 100.000,
            ),
            array(
                "user_id" => 106,
                "apartment_id" => 609,
                "share" => 100.000,
            ),
            array(
                "user_id" => 106,
                "apartment_id" => 611,
                "share" => 100.000,
            ),
            array(
                "user_id" => 106,
                "apartment_id" => 613,
                "share" => 100.000,
            ),
            array(
                "user_id" => 107,
                "apartment_id" => 709,
                "share" => 100.000,
            ),
            array(
                "user_id" => 108,
                "apartment_id" => 901,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 101,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 104,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 106,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 108,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 119,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 201,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 202,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 203,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 204,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 205,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 206,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 306,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 502,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 508,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 511,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 513,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 517,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 610,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 612,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 614,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 616,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 619,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 703,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 705,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 707,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 809,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 905,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 906,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 931,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 937,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 939,
                "share" => 100.000,
            ),
            array(
                "user_id" => 109,
                "apartment_id" => 941,
                "share" => 100.000,
            ),
            array(
                "user_id" => 110,
                "apartment_id" => 914,
                "share" => 3.130,
            ),
            array(
                "user_id" => 111,
                "apartment_id" => 914,
                "share" => 3.120,
            ),
            array(
                "user_id" => 112,
                "apartment_id" => 914,
                "share" => 2.084,
            ),
            array(
                "user_id" => 113,
                "apartment_id" => 914,
                "share" => 2.083,
            ),
            array(
                "user_id" => 114,
                "apartment_id" => 914,
                "share" => 2.083,
            ),
            array(
                "user_id" => 115,
                "apartment_id" => 914,
                "share" => 6.250,
            ),
            array(
                "user_id" => 116,
                "apartment_id" => 914,
                "share" => 56.250,
            ),
            array(
                "user_id" => 117,
                "apartment_id" => 301,
                "share" => 50.000,
            ),
            array(
                "user_id" => 117,
                "apartment_id" => 303,
                "share" => 50.000,
            ),
            array(
                "user_id" => 118,
                "apartment_id" => 301,
                "share" => 50.000,
            ),
            array(
                "user_id" => 118,
                "apartment_id" => 303,
                "share" => 50.000,
            ),
            array(
                "user_id" => 119,
                "apartment_id" => 311,
                "share" => 100.000,
            ),
            array(
                "user_id" => 120,
                "apartment_id" => 603,
                "share" => 100.000,
            ),
            array(
                "user_id" => 121,
                "apartment_id" => 813,
                "share" => 100.000,
            ),
            array(
                "user_id" => 122,
                "apartment_id" => 735,
                "share" => 100.000,
            ),
            array(
                "user_id" => 122,
                "apartment_id" => 908,
                "share" => 100.000,
            ),
            array(
                "user_id" => 123,
                "apartment_id" => 601,
                "share" => 100.000,
            ),
            array(
                "user_id" => 124,
                "apartment_id" => 919,
                "share" => 100.000,
            ),
            array(
                "user_id" => 125,
                "apartment_id" => 816,
                "share" => 100.000,
            ),
            array(
                "user_id" => 125,
                "apartment_id" => 818,
                "share" => 100.000,
            ),
            array(
                "user_id" => 125,
                "apartment_id" => 820,
                "share" => 100.000,
            ),
            array(
                "user_id" => 126,
                "apartment_id" => 729,
                "share" => 100.000,
            ),
            array(
                "user_id" => 126,
                "apartment_id" => 739,
                "share" => 100.000,
            ),
            array(
                "user_id" => 127,
                "apartment_id" => 506,
                "share" => 100.000,
            ),
            array(
                "user_id" => 128,
                "apartment_id" => 208,
                "share" => 100.000,
            ),
            array(
                "user_id" => 129,
                "apartment_id" => 305,
                "share" => 100.000,
            ),
            array(
                "user_id" => 131,
                "apartment_id" => 110,
                "share" => 100.000,
            ),
            array(
                "user_id" => 132,
                "apartment_id" => 121,
                "share" => 100.000,
            ),
            array(
                "user_id" => 133,
                "apartment_id" => 215,
                "share" => 100.000,
            ),
            array(
                "user_id" => 134,
                "apartment_id" => 216,
                "share" => 100.000,
            ),
            array(
                "user_id" => 135,
                "apartment_id" => 310,
                "share" => 100.000,
            ),
            array(
                "user_id" => 136,
                "apartment_id" => 317,
                "share" => 100.000,
            ),
            array(
                "user_id" => 137,
                "apartment_id" => 414,
                "share" => 50.000,
            ),
            array(
                "user_id" => 137,
                "apartment_id" => 416,
                "share" => 50.000,
            ),
            array(
                "user_id" => 138,
                "apartment_id" => 510,
                "share" => 100.000,
            ),
            array(
                "user_id" => 139,
                "apartment_id" => 512,
                "share" => 33.330,
            ),
            array(
                "user_id" => 140,
                "apartment_id" => 512,
                "share" => 33.330,
            ),
            array(
                "user_id" => 141,
                "apartment_id" => 512,
                "share" => 33.340,
            ),
            array(
                "user_id" => 142,
                "apartment_id" => 519,
                "share" => 100.000,
            ),
            array(
                "user_id" => 142,
                "apartment_id" => 521,
                "share" => 100.000,
            ),
            array(
                "user_id" => 143,
                "apartment_id" => 615,
                "share" => 100.000,
            ),
            array(
                "user_id" => 143,
                "apartment_id" => 617,
                "share" => 100.000,
            ),
            array(
                "user_id" => 144,
                "apartment_id" => 701,
                "share" => 100.000,
            ),
            array(
                "user_id" => 145,
                "apartment_id" => 737,
                "share" => 100.000,
            ),
            array(
                "user_id" => 146,
                "apartment_id" => 801,
                "share" => 100.000,
            ),
            array(
                "user_id" => 146,
                "apartment_id" => 802,
                "share" => 100.000,
            ),
            array(
                "user_id" => 147,
                "apartment_id" => 805,
                "share" => 100.000,
            ),
            array(
                "user_id" => 148,
                "apartment_id" => 815,
                "share" => 100.000,
            ),
            array(
                "user_id" => 148,
                "apartment_id" => 817,
                "share" => 100.000,
            ),
            array(
                "user_id" => 148,
                "apartment_id" => 819,
                "share" => 100.000,
            ),
            array(
                "user_id" => 148,
                "apartment_id" => 821,
                "share" => 100.000,
            ),
            array(
                "user_id" => 149,
                "apartment_id" => 833,
                "share" => 50.000,
            ),
            array(
                "user_id" => 150,
                "apartment_id" => 833,
                "share" => 50.000,
            ),
            array(
                "user_id" => 151,
                "apartment_id" => 835,
                "share" => 100.000,
            ),
            array(
                "user_id" => 152,
                "apartment_id" => 837,
                "share" => 100.000,
            ),
            array(
                "user_id" => 152,
                "apartment_id" => 839,
                "share" => 100.000,
            ),
            array(
                "user_id" => 153,
                "apartment_id" => 848,
                "share" => 50.000,
            ),
            array(
                "user_id" => 154,
                "apartment_id" => 902,
                "share" => 50.000,
            ),
            array(
                "user_id" => 155,
                "apartment_id" => 902,
                "share" => 50.000,
            ),
            array(
                "user_id" => 156,
                "apartment_id" => 903,
                "share" => 100.000,
            ),
            array(
                "user_id" => 157,
                "apartment_id" => 918,
                "share" => 100.000,
            ),
            array(
                "user_id" => 158,
                "apartment_id" => 921,
                "share" => 100.000,
            ),
            array(
                "user_id" => 159,
                "apartment_id" => 414,
                "share" => 50.000,
            ),
            array(
                "user_id" => 159,
                "apartment_id" => 416,
                "share" => 50.000,
            ),
            array(
                "user_id" => 160,
                "apartment_id" => 110,
                "share" => 50.000,
            ),
            array(
                "user_id" => 161,
                "apartment_id" => 848,
                "share" => 50.000,
            ),
            array(
                "user_id" => 164,
                "apartment_id" => 814,
                "share" => 100.000,
            ),
        );

        foreach($data as &$d)
        {
            $now = date('Y-m-d H:i:s');
            $d['created_at'] = $now;
            $d['updated_at'] = $now; // Carbon::now()->timestamp;
        }

        // dd($data);
        DB::transaction(function() use ($data) {
            ApartmentUser::insert($data);
        });
    }
}
