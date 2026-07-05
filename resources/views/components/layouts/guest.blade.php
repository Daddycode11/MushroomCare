<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MushroomCare — Smart Farming Starts With Smart Sensing' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --forest: #1B2E1F;
            --moss: #3D5A45;
            --cream: #E8DFC8;
            --amber: #C9A648;
            --soft: #F7F4ED;
        }
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Manrope', sans-serif; letter-spacing: -0.02em; }
    </style>
</head>
<body class="antialiased bg-[#F7F4ED] text-[#1B2E1F]">
    {{ $slot }}
</body>
</html>