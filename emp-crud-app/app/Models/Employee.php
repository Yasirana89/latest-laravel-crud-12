<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Employee extends Model
{
    use HasFactory;

    /**
     * Generic method to fetch paginated data
     */
    public static function paginateData(string $table, int $perPage = 10)
    {
        return DB::table($table)->orderBy('id', 'desc')->paginate($perPage);
    }

    /**
     * Generic method to insert new data
     */
    public static function insertData(string $table, array $data)
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        return DB::table($table)->insertGetId($data);
    }

    /**
     * Generic method to update data by ID
     */
    public static function updateData(string $table, int $id, array $data)
    {
        $data['updated_at'] = now();
        return DB::table($table)->where('id', $id)->update($data);
    }

    /**
     * Generic method to fetch single record(s)
     */
    public static function fetchData(string $table, array $conditions = [])
    {
        $query = DB::table($table);
        foreach ($conditions as $column => $value) {
            $query->where($column, $value);
        }
        return $query->get();
    }

    /**
     * Generic method to delete data by ID
     */
    public static function deleteData(string $table, int $id)
    {
        return DB::table($table)->where('id', $id)->delete();
    }


    public static function updateDataByColumn(string $table, string $column, int $value, array $data)
    {
        $data['updated_at'] = now();
        return DB::table($table)->where($column, $value)->update($data);
    }

    public static function deleteDataByColumn(string $table, string $column, int $value)
    {
        return DB::table($table)->where($column, $value)->delete();
    }
}
