<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Membre extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $membres = DB::table('membres')->select('id','prenom','nom','telephone','code','statut','created_at')
                            ->orderBy('id','desc')
                            ->get();
        return view('admin.membre.index',compact('membres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.membre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required|min:2|max:120',
            'nom' => 'required|min:2|max:75',
            'telephone' => 'required',
        ]);
        try {
             /** Enregistrement au BD */
             DB::table('membres')->insert([
                'prenom' => $request->input('prenom'),
                'nom' => $request->input('nom'),
                'code'=> 'BB-'.rand(1,9999),
                'telephone' => $request->input('telephone'),
                'adresse' => $request->input('adresse'),
                'created_at' => now(),
            ]);
             /** Envoi notification du message de réussite */
             return redirect()->route('membre.index')
            ->with('success','Membre ajouté avec succès');

        } catch (\Throwable $th) {
            /** Envoi notification du message d'erreur */
            return redirect()->route('membre.create')
            ->with('error','Erreur lors de l\'ajout du membre '.$th);
        }
      

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if(!empty($id)){
            //recuperer les données du memebre à modifier
           $membre =  DB::table('membres')->select('id','prenom','nom','telephone','adresse')
                                ->where('id',$id)
                                ->first();
               return view('admin.membre.edit',compact('membre'));
        } else{
            abort(404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
            'prenom' => 'required|min:2|max:120',
            'nom' => 'required|min:2|max:75',
            'telephone' => 'required',
        ]);

        try {
           DB::table('membres')->where('id',$id)
            ->update([
                'prenom' => $request->input('prenom'),
                'nom' => $request->input('nom'),
                'telephone' => $request->input('telephone'),
                'adresse' => $request->input('adresse'),
                'updated_at' => now(),
            ]);

            /** Envoi notification du message de réussite */
             return redirect()->route('membre.index')
            ->with('success','Membre modifié avec succès');
        } catch (\Throwable $th) {
             /** Envoi notification du message d'erreur */
            return redirect()->route('membre.edit',['id' => $id])
            ->with('error','Erreur lors de la mise à jour du membre '.$th);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::table('membres')->where('id',$id)->delete();
             /** Envoi notification du message de réussite */
             return redirect()->route('membre.index')
            ->with('success','Membre supprimé avec succès');
        } catch (\Throwable $th) {
           /** Envoi notification du message d'erreur */
            return redirect()->route('membre.index')
            ->with('error','Erreur lors de la suppression du membre '.$th);
        }
    }
}
