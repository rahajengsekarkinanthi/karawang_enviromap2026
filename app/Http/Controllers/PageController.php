<?php

namespace App\Http\Controllers;

use App\Models\pointsModel;
use App\Models\polygonsModel;
use App\Models\polylinesModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{

    public function landingpage()
    {
        $data = [
            'title' => 'Home',
        ];

        return view('home', $data);
    }
    public function peta()
    {
        $data = [
            'title' => 'Map',
            'icon' => 'fa-regular fa-map'
        ];

        return view('map', $data);
    }

    public function insight()
    {
        $jumlahIndustri = DB::table('industri')->count();

        // Total luas industri (Ha)
        $luasIndustri = DB::table('industri')
            ->selectRaw("
            ROUND(
                (SUM(ST_Area(geom::geography))/10000)::numeric,
                2
            ) AS luas
        ")
            ->value('luas');


        // Total luas permukiman (Ha)
        $luasPermukiman = DB::table('permukiman')
            ->selectRaw("
            ROUND(
                (SUM(ST_Area(geom::geography))/10000)::numeric,
                2
            ) AS luas
        ")
            ->value('luas');


        // Total luas permukiman terdampak buffer 3000m (Ha)
        $luasTerdampak = DB::selectOne("
        SELECT ROUND(
            (
                SUM(
                    ST_Area(
                        ST_Intersection(
                            p.geom,
                            b.geom
                        )::geography
                    )
                ) / 10000
            )::numeric,
            2
        ) AS luas
        FROM permukiman p
        JOIN \"3000m\" b
        ON ST_Intersects(p.geom, b.geom)
    ")->luas;


        $data = [
            'title' => 'Insight',
            'icon' => 'fa-solid fa-chart-line',
            'jumlahIndustri' => $jumlahIndustri,
            'luasIndustri' => $luasIndustri ?? 0,
            'luasPermukiman' => $luasPermukiman ?? 0,
            'luasTerdampak' => $luasTerdampak ?? 0,
        ];

        return view('insight', $data);
    }
}
