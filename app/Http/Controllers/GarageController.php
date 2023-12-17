<?php

namespace App\Http\Controllers;

use App\Models\Garage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class GarageController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'fetchGarages']);
    }




    public function index(Request $request){

        return Inertia::render('Welcome');

    }

    public function fetchGarages(Request $request){

        return response()->json([
            'garages' => Garage::latest()->paginate(20),
        ]);

    }


    public function create(){

        return Inertia::render('GarageCreate');

    }

    public function store(Request $request){

        $validated = $request->validate([
            'user_id'   => 'required',
            'addr'      => 'required',
            'lat'       => 'required',
            'lng'       => 'required',
            'phone'     => '',
            'img'       => 'nullable|image|mimes:jpg',
            'open_day'  => 'date',
            'open'      => 'bool',
        ]);


        $rutaImagen = $validated['img']->store('upload-garage', 'public');
        
        Garage::create([
            'user_id'   => $validated['user_id'],
            'addr'      => $validated['addr'],
            'lat'       => $validated['lat'],
            'lng'       => $validated['lng'],
            'phone'     => $validated['phone'],
            'img'       => $rutaImagen,
            // 'open_day'  => $validated['open_day'],
            // 'open'      => $validated['open']
        ]);

        return Redirect::route('garage.index');

    }

    public function show($garage){


    }

    public function edit(Garage $garage){
    
        return Inertia::render('GarageEdit',[
            'garage' => $garage
        ]);
    }

    public function update(Request $request, Garage $garage){

        
        $validated = $request->validate([
            'addr'      => 'required',
            'lat'       => 'required',
            'lng'       => 'required',
            'phone'     => '',
            'img'       => 'nullable|image|mimes:jpg',
            'open_day'  => 'date',
            'open'      => 'bool',
        ]);    
    
        $garage->addr = $validated['addr'];
        $garage->lat = $validated['lat'];
        $garage->lng = $validated['lng'];
        $garage->phone = $validated['phone'];


        if(request('img')){
            $rutaImagen = $validated['img']->store('upload-garage', 'public');
            Storage::disk('public')->delete($garage->img);
            $garage->img = $rutaImagen;
        }

    
        $garage->save();

        return Redirect::route('garage.index');
        
    }
    
    public function destroy(Garage $garage){

        
        Storage::disk('public')->delete($garage->img);
        $garage->delete();
        
        return Redirect::route('garage.index');        
    }

}

