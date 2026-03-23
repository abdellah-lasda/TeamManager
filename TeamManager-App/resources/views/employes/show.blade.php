<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="w-full min-h-screen bg-gray-50 p-3 flex flex-col gap-5" >

    <div class="flex" >
        <a href="{{route('employes.index')}}" class="mt-2 border border-blue-600 text-blue-600 p-2 flex items-center gap-2 " ><x-lucide-move-left class="size-4 text-blue-600" /><span>Retour à la liste</span></a>
    </div>
   
    <section class="gap-10 p-5 py-8 items-center flex bg-white  " id="paneau">
        <div class=" size-16 bg-blue-600 text-white flex justify-center items-center p-3 rounded-full uppercase font-semibold text-3xl " ><span>{{$emp['prenom'][0].$emp['nom'][0]}}</span></div>
        <div>
            <h2 class="capitalize text-lg font-semibold">{{$emp['nom_complete']}}</h2>
            <div>
                <span class="bg-blue-100 text-[11.5px] font-medium text-blue-800 py-0.5 px-2 rounded-xl " >{{$emp['service']}}</span>
                <span class="text-gray-400 text-[13px] " >Employé depuis le {{$emp['date_embauche']}}</span>
            </div>
        </div>
    </section>

    <main class="grid grid-cols-12 gap-3" >
        <section class="p-3 col-span-12 sm:col-span-6 lg:col-span-4 px-4 bg-white rounded-xl border border-gray-300" >
            <h3 class="text-blue-700 font-medium py-1 border-b border-b-gray-300" > informations personnelles </h3>
            <table class="w-full" >
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Nom complet</td>
                    <td class="font-medium" >{{$emp['nom_complete']}}</td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Email</td>
                    <td class="font-medium" >{{$emp['email']}}</td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Téléphone</td>
                    <td class="font-medium" >{{$emp['telephone']}}</td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Adresse</td>
                    <td class="font-medium" >{{$emp['adresse']}}</td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Date naissance</td>
                    <td class="font-medium" >{{$emp['date_naissance']}}</td>
                </tr>
            </table>
        </section>

        <section class="p-3 col-span-12 sm:col-span-6 lg:col-span-4 px-4 bg-white rounded-xl border border-gray-300" >
            <h3 class="text-blue-700 font-medium py-1 border-b border-b-gray-300" > informations professionnelles </h3>
            <table class="w-full" >
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Service</td>
                    <td class="font-medium" ><span class="text-[12px] bg-blue-600 place-content-center rounded-md text-white px-2 " >{{$emp['service']}}</span></td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Date embauche</td>
                    <td class="font-medium" >{{$emp['date_embauche']}}</td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >ancienneté</td>
                    <td class="font-medium" >{{$emp['anciennete']}}</td>
                </tr>
                <tr>
                    <td class="text-gray-400 font-medium py-1" >Statut</td>
                    <td class="font-medium" ><span class="text-[12px] {{ $emp['statut'] === "Actif" ? 'bg-green-700' :' bg-orange-300'  }} place-content-center rounded-md text-white px-2 " >{{$emp['statut']}}</span></td>
                </tr>
            </table>
        </section>

        <section class="p-3 col-span-12 sm:col-span-6 lg:col-span-4 px-4 bg-white rounded-xl border border-gray-300" >
            <h3 class="text-blue-700 font-medium py-1 border-b border-b-gray-300" > statistiques </h3>
            <ul class="py-2 gap-2 grid grid-cols-4 " >
                <li class=" col-span-2 rounded-xl border border-gray-300 py-2 text-center" >
                    <span class="text-blue-700 text-lg font-bold" > {{$emp['nbr_projets']}}</span>
                    <h3 class="capitalize text-gray-400" >projets</h3>
                </li>
                <li class=" col-span-2 rounded-xl border border-gray-300 py-2 text-center" >
                    <span class="text-blue-700 text-lg font-bold" > {{$emp['nbr_heures']}}</span>
                    <h3 class="capitalize text-gray-400" >heures</h3>
                </li>
                <li class=" col-span-2 rounded-xl border border-gray-300 py-2 text-center" >
                    <span class="text-blue-700 text-lg font-bold" > {{$emp['nbr_projets_non_completed']}}</span>
                    <h3 class="capitalize text-gray-400" >en cours</h3>
                </li>
                <li class=" col-span-2 rounded-xl border border-gray-300 py-2 text-center" >
                    <span class="text-blue-700 text-lg font-bold" > {{$emp['nbr_projets_completed']}}</span>
                    <h3 class="capitalize text-gray-400" >terminé</h3>
                </li>
                
            </ul>
        </section>
    </main>

    <section class="bg-white rounded-xl border border-gray-300 p-4" >
        <h3 class="text-blue-700 font-medium py-1 border-b border-b-gray-300" > projets de l'employé </h3>
        <ul class="grid grid-cols-12 gap-3 py-3" >
            @foreach ($emp['list_projets'] as $p )
                <li class=" col-span-12 sm:col-span-6 lg:col-span-4 rounded-xl border border-s-3 {{$p["statut"] === "termine"?'border-s-green-700':'border-s-amber-200'}} border-gray-300 p-3 " >
                    <h1>{{$p['titre']}}</h1>
                    <p>Role: <span class="px-2 capitalize text-[12px] bg-gray-200 text-gray-400 rounded-xl" >{{$p['role']}}</span></p>
                    <div class=" w-full flex justify-between items-center" >
                        <span class="text-gray-600" >{{$p['date_fin']}}</span>
                        <span class="" > {{$p['heures_prevues']}}h</span>
                    </div>
                    <div class=" flex justify-end " >
                        <span class="text-[12px] {{ $p['statut'] === "terminé" ? 'bg-green-700' :' bg-orange-300'  }} place-content-center rounded-md text-white px-2 " >{{$p['statut']}}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

</body>
</html>