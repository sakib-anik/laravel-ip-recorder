<?php

namespace App\Http\Controllers;

use App\Models\Ip;
use Illuminate\Http\Request;

class IpController extends Controller
{
    public function index(){
        $ips = Ip::orderBy('id', 'DESC')->get();  // Paginate for large datasets (15 items per page)

        return view('ips.index', compact('ips'));
        
    }
}
