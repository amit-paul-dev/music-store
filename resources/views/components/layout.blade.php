<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <header class="items-center bg-cyan-800">
        <nav class = "flex items-center gap-4 b">
        
            <a href="{{route('store')}}" class="nav-link"> Store </a>
            <a href="#" class="nav-link"> Music </a>
            <a href="#" class="nav-link"> Videos </a>
            <a href="{{route('home')}}" class="nav-link"> Home </a>
            <a href="#" class="nav-link"> Patreon </a>
            <a href="#" class="nav-link"> Tickets</a>
            <a href="#" class="nav-link"> Gallery</a>
            {{-- <div>
                <a href="#" class="nav-link"> Join </a>
                
            </div> --}}
        </nav>
        
    </header>
    <main>
        {{$slot}}
    </main>
    
</body>
</html>
