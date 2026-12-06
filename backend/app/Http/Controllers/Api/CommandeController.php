<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Commande;
use Illuminate\Http\Request;
class CommandeController extends Controller {
 // Valide les données et remplit la colonne "client" (nom du client, colonne obligatoire depuis TP03)
 private function valider(Request $r){
  $d=$r->validate(['numero'=>'required|string|max:255','client_id'=>'required|integer|exists:clients,id','date'=>'required|date','total'=>'required|numeric|min:0']);
  $d['client']=Client::find($d['client_id'])->nom;
  return $d;}
 public function index(){return response()->json(Commande::all());}
 public function store(Request $r){return response()->json(Commande::create($this->valider($r)),201);}
 public function update(Request $r,Commande $commande){$commande->update($this->valider($r));return response()->json($commande);}
 public function destroy(Commande $commande){$commande->delete();return response()->noContent();}
}
