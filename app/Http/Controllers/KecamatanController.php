<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KecamatanController extends Controller
{
    public function geojson()
    {

        $data = DB::selectOne("
            SELECT json_build_object(
                'type', 'FeatureCollection',
                'features', COALESCE(json_agg(
                    json_build_object(
                        'type', 'Feature',
                        'geometry', ST_AsGeoJSON(geom)::json,
                        'properties', to_jsonb(admin_kec) - 'geom'
                    )
                ), '[]'::json)
            ) AS geojson
            FROM admin_kec
        ");

        return response()->json(json_decode($data->geojson));
    }

}
