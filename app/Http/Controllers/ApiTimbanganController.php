<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogBarierGate;
use Illuminate\Support\Facades\Http;

class ApiTimbanganController extends Controller
{
    public function getBearier1(Request $request)
    {
        try {
            $action = !empty($request->action) ? $request->action : "";
            $endpoint = env('API_URL');

            if ($request->from) {
                try {
                    if ($request->tipe == 'close') {
                        $response = Http::get("{$endpoint}?action_close={$action}");
                    } else {
                        $response = Http::get("{$endpoint}?Action={$action}");
                    }

                    $data = $response->body();

                    return $data;
                } finally {
                    $name = auth()->user()->fullname;
                    $log = new LogBarierGate();
                    $log->plant = "-";
                    $log->sequence = "-";
                    $log->arrival_date = date('Y-m-d');
                    $log->date_at = date('Y-m-d');
                    if ($request->tipe == 'close') {
                        $log->status = "close gate {$action} - by Dashboard Web | {$name}";
                        $log->next_status = "close gate {$action} - by Dashboard Web | {$name}";
                    } else {
                        $log->status = "open gate {$action} - by Dashboard Web | {$name}";
                        $log->next_status = "open gate {$action} - by Dashboard Web | {$name}";
                    }
                    $log->code_bg = 0;
                    $log->save();
                }
            } else {
                // OPEN OR CLOSE FROM SAP
                if ($request->tipe == 'close') {
                    $response = Http::get("{$endpoint}?action_close={$action}");
                } else {
                    $response = Http::get("{$endpoint}?Action={$action}");
                }

                $data = $response->body();

                return $data;
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function get_barrier_new(Request $request)
    {
        try {
            $api_url = env('API_URL');
            $from = $request->from;
            $wb = $request->wb;
            /* type truck = short (gandeng = 1),
            type truck = long (manuver = 1),
            type truck = normal (manuver = 0, gandeng = 0) */
            $wb_condition = $request->wb_condition;
            $open_gate = $request->open_gate;
            $close_gate = $request->close_gate;

            if ($from) {
                try {
                    $response = Http::post("{$api_url}?WB={$wb}", [
                        "open" => $open_gate,
                        "close" => $close_gate,
                        "gandeng" => ($wb_condition == "short") ? 1 : 0,
                        "manuver" => ($wb_condition == "long") ? 1 : 0
                    ]);

                    $data = $response->body();

                    return $data;
                } finally {
                    $name = auth()->user()->fullname;
                    $log = new LogBarierGate();
                    $log->plant = "-";
                    $log->sequence = "-";
                    $log->arrival_date = date('Y-m-d');
                    $log->date_at = date('Y-m-d');
                    if ($close_gate) {
                        $log->status = "WB {$wb}, close gate {$close_gate} - by Dashboard Web | {$name}";
                        $log->next_status = "WB {$wb}, close gate {$close_gate} - by Dashboard Web | {$name}";
                    } else {
                        $log->status = "WB {$wb}, open gate {$open_gate} - by Dashboard Web | {$name}";
                        $log->next_status = " WB {$wb}, open gate {$open_gate} - by Dashboard Web | {$name}";
                    }
                    $log->code_bg = 0;
                    $log->save();
                }
            } else {
                // OPEN OR CLOSE FROM SAP
                try {
                    $response = Http::post("{$api_url}?WB={$wb}", [
                        "open" => $open_gate,
                        "close" => $close_gate,
                        "gandeng" => ($wb_condition == "short") ? 1 : 0,
                        "manuver" => ($wb_condition == "long") ? 1 : 0
                    ]);

                    $data = $response->body();

                    return $data;
                } finally {
                    $name = auth()->user()->fullname;
                    $log = new LogBarierGate();
                    $log->plant = "-";
                    $log->sequence = "-";
                    $log->arrival_date = date('Y-m-d');
                    $log->date_at = date('Y-m-d');
                    if ($close_gate) {
                        $log->status = "WB {$wb}, close gate {$close_gate} - by SAP";
                        $log->next_status = "WB {$wb}, close gate {$close_gate} - by SAP";
                    } else {
                        $log->status = "WB {$wb}, open gate {$open_gate} - by SAP";
                        $log->next_status = " WB {$wb}, open gate {$open_gate} - by SAP";
                    }
                    $log->code_bg = 0;
                    $log->save();
                }
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
