<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\employe_projet;
use App\Models\Profile;
use App\Models\Projet;
use App\Models\Service;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;

use function Illuminate\Support\years;
use function Symfony\Component\Clock\now;

class EmployeController extends Controller
{

    public function index()
    {
        $employes = Employe::with(['profile','service','projets'])->paginate(2) ;
        
        // foreach($employes as $e){
        //     $id = $e->id;
        //     $email = $e->email;
        //     $nom = $e->nom;
        //     $prenom = $e->prenom;
        //     $tel = $e->profile?->telephone ;
        //     $service = $e->service->nom;
        //     $date_embauche = $e->date_embauche ;
        //     $projets = [];
        //     foreach($e->projets as $p){
        //         array_push($projets,$p?->titre);
        //     }

        //     $emp = [
        //         'id'=>$id,
        //         'nom'=>$nom,
        //         'prenom'=>$prenom,
        //         'email'=>$email,
        //         'telephone'=>$tel,
        //         'service'=>$service,
        //         'date_embauche'=>$date_embauche,
        //         'projets'=>$projets
        //     ];
        //     array_push($list,$emp);
        // }

        // echo $employes ;
        return view('employes.index',compact('employes'));
    }




    public function show(Employe $employe)
    {        
        // informations personnelles 
        $nom_complete = $employe->prenom." ".$employe->nom;
        $nom = $employe->nom;
        $prenom = $employe->prenom;
        $email = $employe->profile->email;
        $tel = $employe->profile?->telephone ;
        $adresse = $employe->profile?->adresse ;
        $date_naissance = $employe->profile?->date_naissance ;

        // informations professionnelles 
        $service = $employe->service->nom;
        $date_embauche = Carbon::parse($employe->date_embauche) ;
        $anciennete  = $date_embauche->diff(now())->format('%y ans et %m mois %d jours');
        $statut = $employe->projets()->where('date_fin','>',today())->count() > 0 ? "Actif" :"Inactif";

        // Statistiques
        $nbr_projets = $employe->projets()->count();
        $nbr_projets_completed = $employe->projets()->where('date_fin','<',today())->count();
        $nbr_projets_non_completed = $employe->projets()->where('date_fin','>',today())->count();
        $nbr_heures = $employe->projets()->sum('heures_prevues') ;
        
        // Projets de l'employé
        $list_projets = [] ;
        foreach($employe->projets as $p){
            $titre = $p->titre ;
            $role = $p->pivot->role ;
            $date_fin = $p->date_fin ;
            $projet_statut = Carbon::parse($date_fin) > now() ? "en cours ": "terminé";
            array_push($list_projets,[
                'titre'=>$titre,
                'role'=>$role,
                'date_fin'=>$date_fin,
                "statut"=>$projet_statut,
                'heures_prevues'=>$p->pivot->heures_prevues
            ]);
        }
        
        

        $emp = [
            'id'=>$employe->id,
            'nom_complete'=>$nom_complete,
            'nom'=>$nom,
            'prenom'=>$prenom,
            'email'=>$email,
            'telephone'=>$tel,
            'adresse'=>$adresse,
            'date_naissance'=>$date_naissance,
            
            'service'=>$service,
            'date_embauche'=>$date_embauche,
            'anciennete'=>$anciennete,
            'statut'=>$statut,

            'nbr_projets'=>$nbr_projets,
            'nbr_projets_completed'=>$nbr_projets_completed,
            'nbr_projets_non_completed'=>$nbr_projets_non_completed,
            'nbr_heures'=>$nbr_heures,

            'list_projets'=>$list_projets
            ];
        return view('employes.show',compact('emp'));
    }

   
}
