<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="w-full h-screen bg-gray-50 ">

    <header class=" p-1 px-3 min-h-[10vh] bg-amber-200 w-full items-center " >
        <div class="flex items-center gap-3 w-full" >
            <x-lucide-users class="size-6" />
            <h1 class="font-bold text-2xl text-blue-600" >Liste des services</h1>
        </div>
        <p class="text-gray-500" >Gestion des départemets et de leurs employés</p>
    </header>

    <main class=" p-3 " >

        <ul class="gap-3 list-unstyled grid grid-cols-2">
            <li class=" sm:col-span-1 col-span-2 rounded-xl border bg-white border-gray-300 py-2 text-center" >
                <span class="text-blue-700 text-lg font-bold" > {{$services->count()}}</span>
                <h3 class="text-gray-400 uppercase " >services </h3>
            </li>
            <li class=" sm:col-span-1 col-span-2 rounded-xl border bg-white border-gray-300 py-2 text-center" >
                <span class="text-blue-700 text-lg font-bold" > {{ $total_employes }}</span>
                <h3 class="text-gray-400 uppercase " >employés</h3>
            </li>
        </ul>





        <section class="grid grid-cols-12 py-3 gap-3 " >
            @foreach ($services as $serv )

                <section class="p-3 col-span-12 sm:col-span-6 lg:col-span-4 px-4 bg-white rounded-xl border border-gray-300 border-s-3 border-s-blue-600" >
                    
                    <div class=" text-blue-700 font-medium py-1 border-b border-b-gray-300 flex justify-between items-center" > 
                        <div>
                            <h2 class="flex gap-3" >
                                <span class="text-semibold text-xl">{{ $serv->nom }}</span>
                                <span class="text-[12px] place-content-center bg-blue-200 font-bold rounded-xl text-blue-500  px-2 " >{{$serv->employes->count()}} employées</span>
                            </h2>
                            <p class="text-gray-400 line-clamp-1" >{{$serv->description}}</p>
                        </div>
                        <div>
                            <a class="text-sm" href="{{route('projets.show',$serv->id)}}">projets detailles</a>
                        </div>
                    </div>



                    <div>
                        <span class="font-semibold" >Liste des employes ({{$serv->employes->count()}})</span>
                        <ul class="list-unstyled bg-gray-100  my-2" >
                            @foreach ($serv->employes as $emp)
                                <li class=" hover:bg-gray-50 duration-200 transition-all ease-linear justify-between px-2 items-center border-b border-b-gray-300 flex min-h-5  " id="paneau">
                                    <div>
                                        <h2 class="capitalize text-lg font-semibold ">{{$emp->prenom." ".$emp->nom}}</h2>
                                        <div class="flex gap-3" >
                                            <span class="text-gray-400 text-[13px] " >{{$emp->email}}</span>
                                            <span class="text-gray-400 text-[13px] " >{{$emp->profile->telephone}}</span>
                                        </div>
                                    </div>
                                    <a href="{{route('employes.show',$emp->id)}}"><x-lucide-circle-arrow-right class=" hover:cursor-pointer duration-200 transition-all ease-linear hover:text-blue-500 size-5 " /></a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    








                    
                   
                </section>

                {{-- <div class="border rounded-2xl" >
                    
                    
                    <section>

                        @foreach ($serv['list_employes'] as $emp)
                            <div class="my-2 bg-amber-100 border" >
                                <span>{{$emp['nom']}}</span>
                                <h2>{{ $emp['prenom']." ".$emp['nom']}}</h2>
                                <p>{{$emp['email']}}</p>
                                <p>{{$emp['telephone']}}</p>
                            </div>
                        @endforeach

                    </section>


                </div> --}}
        
            @endforeach
        </section>
    </main>
    
    

    
    
    
</body>
</html>