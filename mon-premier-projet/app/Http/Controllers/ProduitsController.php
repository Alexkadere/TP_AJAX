<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;    
use App\Models\Produit;

class ProduitsController extends Controller
{
    function liste(){
        return response()->json(Produit::all());
    }
    function detail($id){
    // Code permettant d'obtenir le produit avec l'identifiant $id (find($id))
    return response()->json(Produit::find($id));
    }
    function ajouter(Request $request){
    $produit = new Produit();
    $produit->nom = $request->nom;
    $produit->description = $request->description;
    $produit->lien_image = $request->lien_image;
    $produit->prix = $request->prix;
    $produit->tva = $request->tva;
    $produit->save();
    return response()->json($produit);
}
    
}
