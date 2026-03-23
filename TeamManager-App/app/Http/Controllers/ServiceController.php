<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $total_services = Service::count();
        // $total_employes = Employe::count();
        // $list_services = [];

        // foreach(Service::all() as $s){
        //     $list_employes = [];
        //     foreach($s->employes as $e){
        //         array_push($list_employes,[
        //             'id'=>$e->id,
        //             'nom'=>$e->nom,
        //             'prenom'=>$e->prenom,
        //             'email'=>$e->email,
        //             'telephone'=>$e->profile?->telephone
        //         ]);
        //     }
        //     array_push($list_services,[
        //         'id'=>$s->id,
        //         'nom'=>$s->nom,
        //         'description'=>$s->description,
        //         'nbr_employes'=>$s->employes()->count(),
        //         'list_employes'=>$list_employes
        //     ]);
        // }

        // $services = [
        //     'total_services'=>$total_services,
            // 'total_employes'=>$total_employes,
        //     'list_services'=>$list_services
        // ];
        $total_employes =Employe::count();
        $services = Service::with(['employes','employes.profile'])->get();
        // echo $services ;
        return view('services.index',compact(['services','total_employes']));
    }

}
