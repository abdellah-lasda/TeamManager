<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    
    public function show(Projet $projet)
    {   
        $statut = $projet->date_fin  ? "en cours" :"terminé";
        $duree = ceil(Carbon::parse($projet->date_debut)->diffInMonths($projet->date_fin));
        $nbr_membres = $projet->employes()->count()+1;
        $nbr_heures = $projet->employes()->sum('heures_prevues')+30;
        $employes = [];

        foreach($projet->employes as $e){
            array_push($employes,[
                'nom'=>$e->nom,
                'prenom'=>$e->prenom,
                'service'=>$e->service->nom,
                'role'=>$e->pivot->role,
                'heures_prevues'=>$e->pivot->heures_prevues
            ]);
        }

        $pro = [
            "statut"=>$statut,
            "titre"=>$projet->titre,
            "description"=>$projet->description,
            "date_debut"=>$projet->date_debut,
            "date_fin"=>$projet->date_fin,
            "date_debut_formed"=>Carbon::parse($projet->date_debut)->locale('fr')->translatedFormat('j F Y'),
            "date_fin_formed"=>Carbon::parse($projet->date_fin)->locale('fr')->translatedFormat('j F Y'),
            'duree'=>$duree,
            'nbr_membres'=>$nbr_membres,
            'nbr_heures'=>$nbr_heures,
            'chef_projet'=>[
                'nom'=>$projet->chef_projet->nom,
                'prenom'=>$projet->chef_projet->prenom,
                'service'=>$projet->chef_projet->service->nom,
                'role'=>"Lead Dev",
                'heures_prevues'=>30
            ],
            'list_employes'=>$employes
        ];

        // $projet = Projet::with(['employes','chef_projet','employes.service','employes.profile'])->get();
        // echo $projet ;

        return view('projets.show',compact('pro')) ;
    }

}
