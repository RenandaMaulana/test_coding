<?php

namespace App\Http\Controllers;

use App\Models\kategories;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view(
            'kategories.index.index'

        );
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->name;


        // dd($request->hargamin, $request->hargamax);

        $data_search = kategories::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('name', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->select('kode', 'name')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = kategories::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategories.form.index', $data);
    }
}
