<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
        {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> --}}
    @vite('resources/css/app.css')
</head>
<body class="w-full min-h-screen bg-gray-50  " >
    <section class=" w-full sm:[90%] min-h-full " >
        <header class=" px-3 min-h-[10vh] gap-3 flex items-center bg-amber-200 w-full" >
            <x-lucide-users class="size-6" />
            <h1 class="font-bold text-lg" >Liste des employés</h1>
        </header>
        <main class="w-full sm:px-8 grid grid-cols-12 gap-3 gap-x-5 p-3" >
            @foreach ($employes as $emp)
                <div class="rounded-xl row col-span-12 sm:col-span-6 lg:col-span-4 " >
                    <div class="h-10 rounded-t-xl bg-blue-300 px-2 flex gap-2 items-center" >
                        <span class="s-4.5 inline-block text-white bg-amber-200 rounded-full p-2" >
                            <x-lucide-user class="size-4" />
                        </span>
                        <p class="font-semibold capitalize" >{{$emp->prenom." ".$emp->nom}}</p>
                    </div>
                    <div class="p-3 bg-white" >
                        <table class="w-full" >
                            <tr class="border-b border-b-gray-300  place-content-center " >
                                <td class="flex gap-4 items-center py-2" > <x-lucide-mail class="size-4.5 text-blue-300 " /><span class="text-gray-400 capitalize" >Email</span> </td>
                                <td class="py-2">{{$emp->email}}</td>
                            </tr>
                            <tr class="border-b border-b-gray-300  place-content-center " >
                                <td class="flex gap-4 items-center py-2" > <x-lucide-phone class="size-4.5 text-blue-300 " /><span class="text-gray-400 capitalize" >telephone</span> </td>
                                <td class="py-2">{{$emp->profile->telephone}}</td>
                            </tr>
                            <tr class="border-b border-b-gray-300  place-content-center " >
                                <td class="flex gap-4 items-center py-2" > <x-lucide-hotel class="size-4.5 text-blue-300 " /><span class="text-gray-400 capitalize" >service</span> </td>
                                <td class="py-2"><span class="bg-green-200 text-[12px] font-medium text-green-800 py-0.5 px-2 rounded-xl" >{{$emp->service->nom}}</span></td>
                            </tr>
                            <tr class="border-b border-b-gray-300  place-content-center " >
                                <td class="flex gap-4 items-center py-2" > <x-lucide-calendar class="size-4.5 text-blue-300 " /><span class="text-gray-400 capitalize" >embauche</span> </td>
                                <td class="py-2">{{$emp->date_embauche}}</td>
                            </tr>
                            <tr class="border-b border-b-gray-300  place-content-center " >
                                <td class="flex gap-4 items-center py-2" > <x-lucide-calendar-days class="size-4.5 text-blue-300 " /><span class="text-gray-400 capitalize" >projets</span> </td>
                                <td class="py-2">
                                    @foreach ($emp->projets as $p)
                                        <span class=" bg-blue-200 text-[11.5px] font-medium text-blue-800 py-0.5 px-2 rounded-xl " >{{$p->titre}}</span>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                        <a href="{{route('employes.show',$emp->id)}}" class="inline-block rounded-xl px-2 py-2 mt-1 text-white bg-blue-700 " >Profile</a>
                    </div>
                </div>
            @endforeach
        </main>
        <div class="flex justify-center " >
            {{ $employes->links() }}
        </div> 
    </section>
</body>
</html>