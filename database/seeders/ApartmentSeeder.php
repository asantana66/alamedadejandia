<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Apartment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ApartmentSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
        [
            "id" => 101,
            "coefficient" => 0.38314
        ],
        [
            "id" => 102,
            "coefficient" => 0.38314
        ],
        [
            "id" => 103,
            "coefficient" => 0.38314
        ],
        [
            "id" => 104,
            "coefficient" => 0.38314
        ],
        [
            "id" => 105,
            "coefficient" => 0.38314
        ],
        [
            "id" => 106,
            "coefficient" => 0.38314
        ],
        [
                "id" => 107,
                "coefficient" => 0.38314
        ],
        [
                "id" => 108,
                "coefficient" => 0.38314
        ],
        [
                "id" => 109,
                "coefficient" => 0.38314
        ],
        [
            "id" => 110,
            "coefficient" => 0.38314
        ],
        [
            "id" => 111,
            "coefficient" => 0.38314
        ],
        [
            "id" => 112,
            "coefficient" => 0.38314
        ],
        [
            "id" => 113,
            "coefficient" => 0.38314
        ],
        [
            "id" => 114,
            "coefficient" => 0.38314
        ],
        [
            "id" => 115,
            "coefficient" => 0.38314
        ],
        [
            "id" => 116,
            "coefficient" => 0.38314
        ],
        [
            "id" => 117,
            "coefficient" => 0.38314
        ],
        [
            "id" => 119,
            "coefficient" => 0.38314
        ],
        [
            "id" => 121,
            "coefficient" => 0.38314
        ],
        [
            "id" => 123,
            "coefficient" => 0.38314
        ],
        [
            "id" => 201,
            "coefficient" => 0.38314
        ],
        [
            "id" => 202,
            "coefficient" => 0.38314
        ],
        [
            "id" => 203,
            "coefficient" => 0.38314
        ],
        [
            "id" => 204,
            "coefficient" => 0.38314
        ],
        [   
            "id" => 205,
            "coefficient" => 0.38314
        ],
        [
            "id" => 206,
            "coefficient" => 0.38314
        ],
        [
            "id" => 207,
            "coefficient" => 0.38314
        ],
        [
            "id" => 208,
            "coefficient" => 0.38314
        ],
        [
            "id" => 209,
            "coefficient" => 0.38314
        ],
        [
            "id" => 210,
            "coefficient" => 0.38314
        ],
        [
            "id" => 211,
            "coefficient" => 0.38314
        ],
        [
            "id" => 212,
            "coefficient" => 0.38314
        ],
        [
            "id" => 213,
            "coefficient" => 0.38314
        ],
        [
            "id" => 214,
            "coefficient" => 0.38314
        ],
        [
            "id" => 215,
            "coefficient" => 0.38314
        ],
        [
            "id" => 216,
            "coefficient" => 0.38314
        ],
        [
            "id" => 217,
            "coefficient" => 0.38314
        ],
        [
            "id" => 219,
            "coefficient" => 0.38314
        ],
        [
            "id" => 221,
            "coefficient" => 0.38314
        ],
        [
            "id" => 223,
            "coefficient" => 0.38314
        ],
        [
            "id" => 301,
            "coefficient" => 0.38314
        ],
        [
            "id" => 302,
            "coefficient" => 0.38314
        ],
        [
            "id" => 303,
            "coefficient" => 0.38314
        ],
        [
            "id" => 304,
            "coefficient" => 0.38314
        ],
        [
            "id" => 305,
            "coefficient" => 0.38314
        ],
        [
            "id" => 306,
            "coefficient" => 0.38314
        ],
        [
            "id" => 307,
            "coefficient" => 0.38314
        ],
        [
            "id" => 308,
            "coefficient" => 0.38314
        ],
        [
            "id" => 309,
            "coefficient" => 0.38314
        ],
        [
            "id" => 310,
            "coefficient" => 0.38314
        ],
        [
            "id" => 311,
                "coefficient" => 0.38314
        ],
        [
            "id" => 312,
            "coefficient" => 0.38314
        ],
        [
            "id" => 313,
            "coefficient" => 0.38314
        ],
        [
            "id" => 314,
            "coefficient" => 0.38314
        ],
        [
            "id" => 315,
            "coefficient" => 0.38314
        ],
        [
            "id" => 316,
            "coefficient" => 0.38314
        ],
        [
            "id" => 317,
            "coefficient" => 0.38314
        ],
        [
            "id" => 319,
            "coefficient" => 0.38314
        ],
        [
            "id" => 321,
                "coefficient" => 0.38314
        ],
        [
            "id" => 323,
            "coefficient" => 0.38314
        ],
        [
            "id" => 401,
            "coefficient" => 0.38314
        ],
            [
            "id" => 402,
            "coefficient" => 0.38314
        ],
        [
            "id" => 403,
            "coefficient" => 0.38314
        ],
        [
            "id" => 404,
            "coefficient" => 0.38314
        ],
        [
            "id" => 405,
            "coefficient" => 0.38314
        ],
        [
            "id" => 406,
            "coefficient" => 0.38314
        ],
        [
            "id" => 407,
            "coefficient" => 0.38314
        ],
        [
            "id" => 408,
            "coefficient" => 0.38314
        ],
        [
            "id" => 409,
            "coefficient" => 0.38314
        ],
        [
            "id" => 410,
            "coefficient" => 0.38314
        ],
        [
            "id" => 411,
            "coefficient" => 0.38314
        ],
        [
            "id" => 412,
            "coefficient" => 0.38314
        ],
        [
            "id" => 413,
            "coefficient" => 0.38314
        ],
        [
            "id" => 414,
            "coefficient" => 0.38314
        ],
        [
            "id" => 415,
            "coefficient" => 0.38314
        ],
        [
            "id" => 416,
            "coefficient" => 0.38314
        ],
        [
            "id" => 417,
            "coefficient" => 0.38314
        ],
        [
            "id" => 419,
            "coefficient" => 0.38314
        ],
        [
            "id" => 421,
            "coefficient" => 0.38314
        ],
        [
            "id" => 423,
            "coefficient" => 0.38314
        ],
        [
            "id" => 425,
            "coefficient" => 0.38314
        ],
        [
            "id" => 427,
            "coefficient" => 0.38314
        ],
        [
            "id" => 501,
            "coefficient" => 0.38314
        ],
        [
            "id" => 502,
            "coefficient" => 0.38314
        ],
        [
            "id" => 503,
            "coefficient" => 0.38314
        ],
        [
            "id" => 504,
            "coefficient" => 0.38314
        ],
        [
            "id" => 505,
            "coefficient" => 0.38314
        ],
        [
            "id" => 506,
            "coefficient" => 0.38314
        ],
        [
            "id" => 507,
            "coefficient" => 0.38314
        ],
        [
            "id" => 508,
            "coefficient" => 0.38314
        ],
        [
            "id" => 509,
            "coefficient" => 0.38314
        ],
        [
            "id" => 510,
            "coefficient" => 0.38314
        ],
        [
            "id" => 511,
            "coefficient" => 0.38314
        ],
        [
            "id" => 512,
            "coefficient" => 0.38314
        ],
        [
            "id" => 513,
            "coefficient" => 0.38314
        ],
        [
            "id" => 514,
            "coefficient" => 0.38314
        ],
        [
            "id" => 515,
            "coefficient" => 0.38314
        ],
        [
            "id" => 516,
            "coefficient" => 0.38314
        ],
        [
            "id" => 517,
            "coefficient" => 0.38314
        ],
        [
            "id" => 519,
            "coefficient" => 0.38314
        ],
        [
            "id" => 521,
            "coefficient" => 0.38314
        ],
        [
            "id" => 523,
            "coefficient" => 0.38314
        ],
        [
            "id" => 525,
            "coefficient" => 0.38314
        ],
        [
            "id" => 527,
            "coefficient" => 0.38314
        ],
        [
            "id" => 601,
            "coefficient" => 0.38314
        ],
        [
            "id" => 602,
            "coefficient" => 0.38314
        ],
        [
            "id" => 603,
            "coefficient" => 0.38314
        ],
        [
            "id" => 604,
            "coefficient" => 0.38314
        ],
        [
            "id" => 605,
            "coefficient" => 0.38314
        ],
        [
            "id" => 606,
            "coefficient" => 0.38314
        ],
        [
            "id" => 607,
            "coefficient" => 0.38314
        ],
        [
            "id" => 608,
            "coefficient" => 0.38314
        ],
        [
            "id" => 609,
            "coefficient" => 0.38314
        ],
        [
            "id" => 610,
            "coefficient" => 0.38314
        ],
        [
            "id" => 611,
            "coefficient" => 0.38314
        ],
        [
            "id" => 612,
            "coefficient" => 0.38314
        ],
        [
            "id" => 613,
            "coefficient" => 0.38314
        ],
        [
            "id" => 614,
            "coefficient" => 0.38314
        ],
        [
            "id" => 615,
            "coefficient" => 0.38314
        ],
        [
            "id" => 616,
            "coefficient" => 0.38314
        ],
        [
            "id" => 617,
            "coefficient" => 0.38314
        ],
        [
            "id" => 619,
            "coefficient" => 0.38314
        ],
        [
            "id" => 621,
            "coefficient" => 0.38314
        ],
        [
            "id" => 623,
            "coefficient" => 0.38314
        ],
        [
            "id" => 625,
            "coefficient" => 0.38314
        ],
        [
            "id" => 627,
            "coefficient" => 0.38314
        ],
        [
            "id" => 701,
            "coefficient" => 0.38314
        ],
        [
            "id" => 702,
            "coefficient" => 0.38314
        ],
        [
            "id" => 703,
            "coefficient" => 0.38314
        ],
        [
            "id" => 704,
            "coefficient" => 0.38314
        ],
        [
            "id" => 705,
            "coefficient" => 0.38314
        ],
        [
            "id" => 706,
            "coefficient" => 0.38314
        ],
        [
            "id" => 707,
            "coefficient" => 0.38314
        ],
        [
            "id" => 708,
            "coefficient" => 0.38314
        ],
        [
            "id" => 709,
            "coefficient" => 0.38314
        ],
        [
            "id" => 710,
            "coefficient" => 0.38314
        ],
        [
            "id" => 711,
            "coefficient" => 0.38314
        ],
        [
            "id" => 712,
            "coefficient" => 0.38314
        ],
        [
            "id" => 713,
            "coefficient" => 0.38314
        ],
        [
            "id" => 714,
            "coefficient" => 0.38314
        ],
        [
            "id" => 715,
            "coefficient" => 0.38314
        ],
        [
            "id" => 716,
            "coefficient" => 0.38314
        ],
        [
            "id" => 717,
            "coefficient" => 0.38314
        ],
        [
            "id" => 718,
            "coefficient" => 0.38314
        ],
        [
            "id" => 719,
            "coefficient" => 0.38314
        ],
        [
            "id" => 720,
            "coefficient" => 0.38314
        ],
        [
            "id" => 721,
            "coefficient" => 0.38314
        ],
        [
            "id" => 722,
            "coefficient" => 0.38314
        ],
        [
            "id" => 723,
            "coefficient" => 0.38314
        ],
        [
            "id" => 724,
            "coefficient" => 0.38314
        ],
        [
            "id" => 725,
            "coefficient" => 0.38314
        ],
        [
            "id" => 726,
            "coefficient" => 0.38314
        ],
        [
            "id" => 727,
            "coefficient" => 0.38314
        ],
        [
            "id" => 728,
            "coefficient" => 0.38314
        ],
        [
            "id" => 729,
            "coefficient" => 0.38314
        ],
        [
            "id" => 730,
            "coefficient" => 0.38314
        ],
        [
            "id" => 731,
            "coefficient" => 0.38314
        ],
        [
            "id" => 732,
            "coefficient" => 0.38314
        ],
        [
            "id" => 733,
            "coefficient" => 0.38314
        ],
        [
            "id" => 734,
            "coefficient" => 0.38314
        ],
        [
            "id" => 735,
            "coefficient" => 0.38314
        ],
        [
            "id" => 736,
            "coefficient" => 0.38314
        ],
        [
            "id" => 737,
            "coefficient" => 0.38314
        ],
        [
            "id" => 738,
            "coefficient" => 0.38314
        ],
        [
            "id" => 739,
            "coefficient" => 0.38314
        ],
        [
            "id" => 740,
            "coefficient" => 0.38314
        ],
        [
            "id" => 741,
            "coefficient" => 0.38314
        ],
        [
            "id" => 742,
            "coefficient" => 0.38314
        ],
        [
            "id" => 744,
            "coefficient" => 0.38314
        ],
        [
            "id" => 746,
            "coefficient" => 0.38314
        ],
        [
            "id" => 748,
            "coefficient" => 0.38314
        ],
        [
            "id" => 801,
            "coefficient" => 0.38314
        ],
        [
            "id" => 802,
            "coefficient" => 0.38314
        ],
        [
            "id" => 803,
            "coefficient" => 0.38314
        ],
        [
            "id" => 804,
            "coefficient" => 0.38314
        ],
        [
            "id" => 805,
            "coefficient" => 0.38314
        ],
        [
            "id" => 806,
            "coefficient" => 0.38314
        ],
        [
            "id" => 807,
            "coefficient" => 0.38314
        ],
        [
            "id" => 808,
            "coefficient" => 0.38314
        ],
        [
            "id" => 809,
            "coefficient" => 0.38314
        ],
        [
            "id" => 810,
            "coefficient" => 0.38314
        ],
        [
            "id" => 811,
            "coefficient" => 0.38314
        ],
        [
            "id" => 812,
            "coefficient" => 0.38314
        ],
        [
            "id" => 813,
            "coefficient" => 0.38314
        ],
        [
            "id" => 814,
            "coefficient" => 0.38314
        ],
        [
            "id" => 815,
            "coefficient" => 0.38314
        ],
        [
            "id" => 816,
            "coefficient" => 0.38314
        ],
        [
            "id" => 817,
            "coefficient" => 0.38314
        ],
        [
            "id" => 818,
            "coefficient" => 0.38314
        ],
        [
            "id" => 819,
            "coefficient" => 0.38314
        ],
        [
            "id" => 820,
            "coefficient" => 0.38314
        ],
        [
            "id" => 821,
            "coefficient" => 0.38314
        ],
        [
            "id" => 822,
            "coefficient" => 0.38314
        ],
        [
            "id" => 823,
            "coefficient" => 0.38314
        ],
        [
            "id" => 824,
            "coefficient" => 0.38314
        ],
        [
            "id" => 825,
            "coefficient" => 0.38314
        ],
        [
            "id" => 826,
            "coefficient" => 0.38314
        ],
        [
            "id" => 827,
            "coefficient" => 0.38314
        ],
        [
            "id" => 828,
            "coefficient" => 0.38314
        ],
        [
            "id" => 829,
            "coefficient" => 0.38314
        ],
        [
            "id" => 830,
            "coefficient" => 0.38314
        ],
        [
            "id" => 831,
            "coefficient" => 0.38314
        ],
        [
            "id" => 832,
            "coefficient" => 0.38314
        ],
        [
            "id" => 833,
            "coefficient" => 0.38314
        ],
        [
            "id" => 834,
            "coefficient" => 0.38314
        ],
        [
            "id" => 835,
            "coefficient" => 0.38314
        ],
        [
            "id" => 836,
            "coefficient" => 0.38314
        ],
        [
            "id" => 837,
            "coefficient" => 0.38314
        ],
        [
            "id" => 838,
        "coefficient" => 0.38314
        ],
        [
            "id" => 839,
            "coefficient" => 0.38314
        ],
        [
            "id" => 840,
            "coefficient" => 0.38314
        ],
        [
            "id" => 841,
            "coefficient" => 0.38314
        ],
        [
            "id" => 842,
            "coefficient" => 0.38314
        ],
        [
            "id" => 844,
            "coefficient" => 0.38314
        ],
        [
            "id" => 846,
            "coefficient" => 0.38314
        ],
        [
            "id" => 848,
            "coefficient" => 0.38314
        ],
        [
            "id" => 901,
            "coefficient" => 0.38314
        ],
        [
            "id" => 902,
            "coefficient" => 0.38314
        ],
        [
            "id" => 903,
            "coefficient" => 0.38314
        ],
        [
            "id" => 904,
            "coefficient" => 0.38314
        ],
        [
            "id" => 905,
            "coefficient" => 0.38314
        ],
        [
            "id" => 906,
            "coefficient" => 0.38314
        ],
        [
            "id" => 907,
            "coefficient" => 0.38314
        ],
        [
            "id" => 908,
            "coefficient" => 0.38314
        ],
        [
            "id" => 909,
            "coefficient" => 0.38314
        ],
        [
            "id" => 910,
            "coefficient" => 0.38314
        ],
        [
            "id" => 911,
            "coefficient" => 0.38314
        ],
        [
            "id" => 912,
            "coefficient" => 0.38314
        ],
        [
            "id" => 913,
            "coefficient" => 0.38314
        ],
        [
            "id" => 914,
            "coefficient" => 0.38314
        ],
        [
            "id" => 915,
            "coefficient" => 0.38314
        ],
        [
            "id" => 916,
            "coefficient" => 0.38314
        ],
        [
            "id" => 917,
            "coefficient" => 0.38314
        ],
        [
            "id" => 918,
            "coefficient" => 0.38314
        ],
        [
            "id" => 919,
            "coefficient" => 0.38314
        ],
        [
            "id" => 920,
            "coefficient" => 0.38314
        ],
        [
            "id" => 921,
            "coefficient" => 0.38314
        ],
        [
            "id" => 922,
            "coefficient" => 0.38314
        ],
        [
            "id" => 923,
            "coefficient" => 0.38314
        ],
        [
            "id" => 924,
            "coefficient" => 0.38314
        ],
        [
            "id" => 925,
            "coefficient" => 0.38314
        ],
        [
            "id" => 926,
            "coefficient" => 0.38314
        ],
        [
            "id" => 927,
            "coefficient" => 0.38314
        ],
        [
            "id" => 928,
            "coefficient" => 0.38314
        ],
        [
            "id" => 929,
            "coefficient" => 0.38314
        ],
        [
            "id" => 930,
            "coefficient" => 0.38314
        ],
        [
            "id" => 931,
            "coefficient" => 0.38314
        ],
        [
            "id" => 932,
            "coefficient" => 0.38314
        ],
        [
            "id" => 933,
            "coefficient" => 0.38314
        ],
        [
            "id" => 934,
            "coefficient" => 0.38314
        ],
        [
            "id" => 935,
            "coefficient" => 0.38314
        ],
        [
            "id" => 936,
            "coefficient" => 0.38314
        ],
        [
            "id" => 937,
            "coefficient" => 0.38314
        ],
        [
            "id" => 938,
            "coefficient" => 0.38314
        ],
        [
            "id" => 939,
            "coefficient" => 0.38314
        ],
        [
            "id" => 940,
            "coefficient" => 0.38314
        ],
        [
            "id" => 941,
            "coefficient" => 0.38314
        ],
        [
            "id" => 942,
            "coefficient" => 0.38314
        ],
        [
            "id" => 944,
            "coefficient" => 0.38314
        ],
        [
            "id" => 946,
            "coefficient" => 0.38314
        ],
        [
            "id" => 948,
            "coefficient" => 0.38314
        ]
    ];

        foreach($data as &$d)
        {
            $now = date('Y-m-d H:i:s');
            $d['created_at'] = $now;
            $d['updated_at'] = $now; // Carbon::now()->timestamp;
        }

        // dd($data);
        DB::transaction(function() use ($data) {
            Apartment::insert($data);
        });
    }
}
