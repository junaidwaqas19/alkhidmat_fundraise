<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Deposit;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Models\user;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ExportsController extends Controller
{

    public static function export($dataObject, $columnsFormat, $filename='export.csv'){
        $headers= array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $filename,
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );
        $columns = collect($columnsFormat);

        $callback = function() use($dataObject,$columns){

            $file = fopen('php://output', 'w');
            fputcsv($file, $columns->keys()->toArray());

            foreach ($dataObject as $data){
                $dataRow = collect([]);
                $columns->map(function($column) use($dataRow,$data){
                    if(is_array($column)){
                        foreach ($column as $key =>$col){
                            $dataValue = $data->{$key}->{$col};
                        }
                    } else {
                        $dataValue = $data->{$column};
                    }
                    $dataRow->push($dataValue);
                });

                fputcsv($file,$dataRow->toArray());
            }

            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
        //return response()->json($callback, 200);
    }
}
