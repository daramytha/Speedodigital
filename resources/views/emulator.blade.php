<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>NES Player</title>
    @vite('resources/js/app.js')
    <style>
        body {
            margin: 0;
            background: #000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
        }
    </style>
</head>
<body>

    {{-- Komponen emulator: system="nes" otomatis menggunakan core fceumm --}}
    <native:emulator 
        name="main" 
        system="nes" 
        :rom="$romPath" 
        class="w-full max-w-md aspect-[4/3]"
    />

    {{-- D-Pad sentuh opsional, gamepad fisik terhubung otomatis --}}
    <div class="mt-6">
        <native:dpad surface="main" class="w-40 h-40" />
    </div>

</body>
</html>
