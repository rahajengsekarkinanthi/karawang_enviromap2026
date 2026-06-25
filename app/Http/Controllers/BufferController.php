<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BufferController extends Controller
{
    public function buffer500()
    {
        $geojson = DB::selectOne("
            SELECT json_build_object(
                'type', 'FeatureCollection',
                'features', json_agg(
                    json_build_object(
                        'type', 'Feature',
                        'geometry', ST_AsGeoJSON(geom)::json,
                        'properties', to_jsonb(t) - 'geom'
                    )
                )
            ) AS geojson
            FROM \"500m\" t
        ");

        return response()->json(json_decode($geojson->geojson));
    }

    public function buffer1000()
    {
        $geojson = DB::selectOne("
            SELECT json_build_object(
                'type', 'FeatureCollection',
                'features', json_agg(
                    json_build_object(
                        'type', 'Feature',
                        'geometry', ST_AsGeoJSON(geom)::json,
                        'properties', to_jsonb(t) - 'geom'
                    )
                )
            ) AS geojson
            FROM \"1000m\" t
        ");

        return response()->json(json_decode($geojson->geojson));
    }

    public function buffer3000()
    {
        $geojson = DB::selectOne("
            SELECT json_build_object(
                'type', 'FeatureCollection',
                'features', json_agg(
                    json_build_object(
                        'type', 'Feature',
                        'geometry', ST_AsGeoJSON(geom)::json,
                        'properties', to_jsonb(t) - 'geom'
                    )
                )
            ) AS geojson
            FROM \"3000m\" t
        ");

        return response()->json(json_decode($geojson->geojson));
    }
}