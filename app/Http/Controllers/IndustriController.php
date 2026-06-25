<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndustriController extends Controller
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
                    'properties', to_jsonb(industri) - 'geom'
                )
            ), '[]'::json)
        ) AS geojson
        FROM industri
    ");

        return response()->json(json_decode($data->geojson));
    }

    public function buffer()
    {
        $data = DB::selectOne("
        SELECT json_build_object(
            'type','FeatureCollection',
            'features', COALESCE(json_agg(
                json_build_object(
                    'type','Feature',
                    'geometry',
                        ST_AsGeoJSON(
                            ST_Buffer(geom::geography, 500)::geometry
                        )::json,
                    'properties', to_jsonb(industri) - 'geom'
                )
            ), '[]'::json)
        ) AS geojson
        FROM industri
    ");

        return response()->json(json_decode($data->geojson));
    }

}