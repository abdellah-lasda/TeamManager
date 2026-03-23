<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="w-full h-screen bg-gray-50 flex flex-col gap-5">
    
    <header class="min-h-30 bg-purple-400/70 w-full px-3 py-5" >
        <h2 class="capitalize text-2xl text-white font-bold" >{{$pro['titre']}}</h2>
        <p class="text-gray-400 truncate max-w-40" >{{$pro['description']}}</p>
        <p class="flex gap-3 items-center mt-2" >
            <span class="rounded-xl text-[13px] font-semibold px-2 {{$pro['statut'] === "en cours" ? "bg-amber-400" : "bg-green-700" }} text-white  " >{{$pro['statut']}}</span>
            <span class="text-gray-400 text-[13px]" >{{$pro['date_debut']." / ".$pro['date_fin']}}</span>
        </p>
    </header>
    
    <main class=" px-4 grid gap-4 grid-cols-12" >
        
       <section class="flex flex-col row col-span-12 lg:col-span-8 gap-4" >
            <div class="p-3 bg-white rounded-xl border-gray-200" >
                <h2 class="font-bold text-lg mb-2" >Description </h2>
                <p>{{$pro['description']}}</p>
            </div>
            <div class="p-3 bg-white rounded-xl border-gray-200" >
                <h2 class="font-bold text-lg mb-2" >Equipe du projet ({{$pro['nbr_membres']}}) </h2>
                <div class=" bg-gray-100 rounded-sm p-3 " >
                    <h6 class="text-gray-400">Chef de projet</h6>
                    <div class="flex justify-between " >
                        <div class=" flex items-center gap-3">
                            <div class="bg-purple-600 font-semibold rounded-full text-lg size-10 place-content-center grid uppercase  text-white" ><span>{{$pro['chef_projet']['prenom'][0].$pro['chef_projet']['nom'][0]}}</span></div>
                            <div>
                                <h2 class="capitalize text-lg font-semibold ">{{$pro['chef_projet']['prenom']." ".$pro['chef_projet']['nom']}}</h2>
                                <div class="flex gap-3" >
                                    <span class="text-gray-400 text-[13px] " >{{$pro['chef_projet']['service']}}</span>
                                    <span class="text-blue-500 bg-blue-100 text-[13px] rounded-xl px-2 p-0.5" >{{$pro['chef_projet']['role']}}</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-lg text-green-700" >{{$pro['chef_projet']['heures_prevues']}}h</p>
                    </div>
                </div>
                <h6 class="text-gray-400 my-2">membre de l'equipe</h6>
                <ul class=" list-unstyled  flex flex-col gap-3" >
                @foreach ($pro['list_employes'] as $e)
                    <li class=" bg-gray-100 rounded-sm p-3 " >
                        <div class="flex justify-between " >
                            <div class="flex items-center gap-3" >
                                <div class="bg-purple-600 font-semibold rounded-full text-lg size-10 place-content-center grid uppercase text-white" >{{$e['prenom'][0].$e['nom'][0]}}</div>
                                <div>
                                    <h2 class="capitalize text-lg font-semibold ">{{$e['prenom']." ".$e['nom']}}</h2>
                                    <div class="flex gap-3" >
                                        <span class="text-gray-400 text-[13px] " >{{$e['service']}}</span>
                                        <span class="text-blue-500 bg-blue-100 text-[13px] rounded-xl px-2 p-0.5" >{{$e['role']}}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-lg  text-green-700" >{{$e['heures_prevues']}}h</p>
                        </div>
                    </li>
                @endforeach
                </ul>
            </div>
       </section>
       <section class="flex flex-col row col-span-12 lg:col-span-4 gap-4" >
        <div class="p-3 bg-white rounded-xl border-gray-200" >
            <h2 class="font-bold text-lg mb-2" >Informations </h2>
            <table class="w-full" >
                <tr class="border-b border-b-gray-300  place-content-center " >
                    <td class="flex gap-4 items-center py-2" ><span class="text-gray-400 capitalize" >Début</span> </td>
                    <td class="py-2">{{$pro['date_debut_formed']}}</td>
                </tr>
                <tr class="border-b border-b-gray-300  place-content-center " >
                    <td class="flex gap-4 items-center py-2" ><span class="text-gray-400 capitalize" >Fin prévue</span> </td>
                    <td class="py-2">{{$pro['date_fin_formed']}}</td>
                </tr>
                <tr class="border-b border-b-gray-300  place-content-center " >
                    <td class="flex gap-4 items-center py-2" ><span class="text-gray-400 capitalize" >Durée</span> </td>
                    <td class="py-2"><span class="bg-green-200 text-[12px] font-medium text-green-800 py-0.5 px-2 rounded-xl" >{{$pro['duree']}} mois</span></td>
                </tr>
                <tr class="border-b border-b-gray-300  place-content-center " >
                    <td class="flex gap-4 items-center py-2" ><span class="text-gray-400 capitalize" >Statut</span> </td>
                    <td class="py-2"><span class="rounded-xl text-[13px] font-semibold px-2 {{$pro['statut'] === "en cours" ? "bg-amber-400" : "bg-green-700" }} text-white ">{{$pro['statut']}}</span></td>
                </tr>
            </table>
        </div>
        <div class="p-3 col-span-12 sm:col-span-6 lg:col-span-4 px-4 bg-white rounded-xl border border-gray-300" >
            <h3 class="text-blue-700 font-medium py-1 border-b border-b-gray-300" > statistiques </h3>
            <ul class="py-2 gap-2 grid grid-cols-4 " >
                <li class=" col-span-2 rounded-xl border border-gray-300 py-2 text-center" >
                    <span class="text-blue-700 text-lg font-bold" > {{$pro['nbr_membres']}}</span>
                    <h3 class="capitalize text-gray-400" >projets</h3>
                </li>
                <li class=" col-span-2 rounded-xl border border-gray-300 py-2 text-center" >
                    <span class="text-blue-700 text-lg font-bold" > {{$pro['nbr_heures']}}</span>
                    <h3 class="capitalize text-gray-400" >heures</h3>
                </li>
            </ul>
        </div>
       </section>
    </main>
</body>
</html>
