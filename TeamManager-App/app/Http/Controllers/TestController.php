<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Profile;
use App\Models\Projet;
use App\Models\Service;
use Carbon\Traits\Date;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function test(){
        
        // question 1 :
        // Service::create(['nom'=>'Informatique','description'=>'service informatique']);
        // Service::create(['nom'=>'Commercial','description'=>'service commercial']);
        // Service::create(['nom'=>'RH','description'=>'service ressource humain']);

        // question 2
        // Service::find(1)->employes()->create(['nom'=>'ahmed','prenom'=>'ali','email'=>'ahmed.ali@gmail.ma','date_embauche'=>'2022/12/11']);
        // Service::find(2)->employes()->create(['nom'=>'idrissi','prenom'=>'houda','email'=>'idrissi.houda@gmail.ma','date_embauche'=>'2022/12/11']);
        // Service::find(3)->employes()->create(['nom'=>'zabiri','prenom'=>'chayma','email'=>'zabiri.chayma@gmail.ma','date_embauche'=>'2020/10/01']);
        // Service::find(2)->employes()->create(['nom'=>'alaoui','prenom'=>'samir','email'=>'alaoui.samir@gmail.ma','date_embauche'=>'2019/12/31'])->get();
        // Service::find(1)->employes()->create(['nom'=>'amani','prenom'=>'zineb','email'=>'amani.zineb@gmail.ma','date_embauche'=>'2023/02/22'])->get();

        // question 3
        // Employe::find(1)->profile()->create(['telephone'=>'0892837461','adresse'=>'marrakech 345 alal fasi','date_naissance'=>'2002/01/05']);
        // Employe::find(2)->profile()->create(['telephone'=>'0892837301','adresse'=>'agadir 345 alal fasi','date_naissance'=>'2000/11/15']);
        // Employe::find(3)->profile()->create(['telephone'=>'0892809461','adresse'=>'sale 345 alal fasi','date_naissance'=>'2004/03/25']);
        // Employe::find(4)->profile()->create(['telephone'=>'0892800461','adresse'=>'rabat 345 alal fasi','date_naissance'=>'2003/02/03']);
        // Employe::find(5)->profile()->create(['telephone'=>'0892830961','adresse'=>'tanger 345 alal fasi','date_naissance'=>'2001/12/15']);

        // question 4
        // Employe::find(1)->projets_chef()->create([
        //     'titre'=>'TaskFlow',
        //     'description'=>'task manager application with full js',
        //     'date_debut'=>'2026/01/12',
        //     'date_fin'=>'2026/04/03',
        // ]);
        // Employe::find(2)->projets_chef()->create([
        //     'titre'=>'AutoMoto',
        //     'description'=>'gestion d une agence automobiler ',
        //     'date_debut'=>'2022/01/12',
        //     'date_fin'=>'2024/04/03',
        // ]);
        // Employe::find(3)->projets_chef()->create([
        //     'titre'=>'Mara365',
        //     'description'=>'Service manager application with full js',
        //     'date_debut'=>'2022/01/12',
        //     'date_fin'=>'2022/04/03',
        // ]);
        // Employe::find(4)->projets_chef()->create([
        //     'titre'=>'MiniFoot',
        //     'description'=>'Matches manager application with full js',
        //     'date_debut'=>'2021/01/12',
        //     'date_fin'=>'2021/04/03',
        // ]);

        // question 5
        // Employe::find(1)->projets()->attach([
        //     1=>['role'=>'designer','heures_prevues'=>120],
        //     2=>['role'=>'manager','heures_prevues'=>40]
        // ]);
        // Employe::find(2)->projets()->attach([
        //     1=>['role'=>'developper mobile','heures_prevues'=>120],
        //     4=>['role'=>'ui/ux designer','heures_prevues'=>40]
        // ]);
        // Employe::find(3)->projets()->attach([
        //     3=>['role'=>'tester','heures_prevues'=>120],
        //     4=>['role'=>'ui/ux designer','heures_prevues'=>40]
        // ]);
        // Employe::find(4)->projets()->attach([
        //     1=>['role'=>'back-end developper','heures_prevues'=>30]
        // ]);
        // Employe::find(5)->projets()->attach([
        //     3=>['role'=>'front-end developper','heures_prevues'=>320],
        //     2=>['role'=>'full-stack developper','heures_prevues'=>290]
        // ]);


        // question 7
        // Employe::find(1)->projets_chef()->create([
        //     'titre'=>'Site Web',
        //     'description'=>'Matches manager application with full js',
        //     'date_debut'=>'2021/01/12',
        //     'date_fin'=>'2021/04/03',
        // ]);

        // question 6
        // $project = Projet::where(['titre'=>'Site Web'])->first();
        // $project->employes()->attach([
        //      3=>['role'=>'front-end developper','heures_prevues'=>320],
        //      2=>['role'=>'full-stack developper','heures_prevues'=>290]
        // ]);



        // Exercice 4 ; 
            //  1 echo Employe::find(1)->profile;
            //  2 echo Profile::find(1)->employe;
            //  3 
                // Employe::find(2)->profile()->create([
                //     "telephone"=>"0612345678",
                //     "adresse"=>"marrakech syba",
                //     "date_naissance"=>"2002/12/09"
                // ]);
            //  4 Employe::find(2)->profile()->update(['adresse'=>'adresse modified']);

 
            //  5 
            // $service = Service::where(['nom'=>"Informatique"])->first();
            // echo $service->employes;

            //  6 echo Employe::find(3)->service ;
            
            //  7 
                // $service = Service::where(['nom'=>"Commercial"])->first();
                // $service->employes()->create([
                //     'nom'=>"idrissi",
                //     'prenom'=>'houda',
                //     "email"=>"houda-idrissi@gmail.ma",
                //     "date_embauche"=>"2019/02/14"
                // ]);

            //  8 
                // echo Employe::find(5)->projets_chef;
            //  9 
                // echo Projet::find(2)->chef_projet;
            // 10
                // Employe::find(2)->projets()->attach(2,['role'=>"developpeur",'heures_prevues'=>40]);
            // 11
                // echo Employe::find(3)->projets;
            // 12
                // echo Projet::find(2)->employes;
            // 13
                // Projet::find(1)->employes()->updateExistingPivot(1,['role'=>'updated role']);
            // 14
                // Projet::find(1)->employes()->detach(1);



    }           
}
