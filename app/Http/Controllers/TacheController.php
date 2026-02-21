<?php

namespace App\Http\Controllers;

use App\Tache;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $tache = Tache::orderBy('created_at','desc')->get();
        return response()->json($tache);
    }

      public function encoursTache()
    {
        //
        $tache = Tache::where('statut','En cours')
        ->orderBy('created_at', 'desc')
        ->get();
        return response()->json($tache);
    }

        public function endTache()
    {
        //
        $tache = Tache::where('statut','Terminé')
        ->orderBy('created_at', 'desc')
        ->get();
        return response()->json($tache);
    }

    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $table = Tache::create([
        'libelle'=>$request->libelle,
        'user_id'=>$request->user_id,
        'statut'=>'En cours',
        'priority'=>$request->priority,
        ]);

        return response()->json($table);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $tache = Tache::findOrFail($id);
    
        $tache->libelle = $request->libelle;
        $tache->priority = $request->priority;
        $tache->save();
        
        return response()->json($tache);


    }
     public function updateStatut(Request $request, $id)
    {
        //return response()->json($id);
        $tache = Tache::where('id',$id)->update(['statut'=>'Terminé']);
        return response()->json($tache);

    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tache = Tache::destroy($id);
        return response()->json('Done');
    }
}
